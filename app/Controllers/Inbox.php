<?php

namespace App\Controllers;

use App\Models\ConversationModel;
use App\Models\MessageModel;
use App\Models\ProductModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Inbox extends BaseController
{
    protected $helpers = ['url', 'form', 'lapak'];

    public function index(?int $activeId = null)
    {
        $uid           = (int) session()->get('user_id');
        $convModel     = new ConversationModel();
        $conversations = $convModel->forUser($uid);

        $active   = null;
        $messages = [];

        if ($activeId !== null) {
            $active = $this->ambilPercakapan($activeId, $uid);

            // tandai pesan dari lawan bicara sebagai sudah dibaca
            $msgModel = new MessageModel();
            db_connect()->table('messages')
                ->where('conversation_id', $activeId)
                ->where('sender_id !=', $uid)
                ->where('is_read', 0)
                ->update(['is_read' => 1]);

            $messages = $msgModel->where('conversation_id', $activeId)->orderBy('id', 'ASC')->findAll();

            $product = (new ProductModel())->find($active['product_id']);
            $otherId = (int) ($active['buyer_id'] == $uid ? $active['seller_id'] : $active['buyer_id']);
            $other   = (new UserModel())->find($otherId);

            $active['product']    = $product;
            $active['other_name'] = $other['name'] ?? 'Pengguna';

            // perbarui badge belum dibaca di daftar kiri
            $conversations = $convModel->forUser($uid);
        }

        return view('inbox/index', [
            'title'         => 'Inbox',
            'conversations' => $conversations,
            'active'        => $active,
            'messages'      => $messages,
            'uid'           => $uid,
        ]);
    }

    /** Mulai (atau lanjutkan) chat dengan penjual dari halaman detail produk. */
    public function start(int $productId)
    {
        $uid     = (int) session()->get('user_id');
        $product = (new ProductModel())->find($productId);
        if (! $product) {
            throw PageNotFoundException::forPageNotFound('Iklan tidak ditemukan.');
        }
        if ((int) $product['user_id'] === $uid) {
            return redirect()->to('/produk/' . $productId)->with('error', 'Ini iklan Anda sendiri.');
        }

        $model = new ConversationModel();
        $conv  = $model->where('product_id', $productId)->where('buyer_id', $uid)->first();
        $convId = $conv
            ? (int) $conv['id']
            : (int) $model->insert([
                'product_id' => $productId,
                'buyer_id'   => $uid,
                'seller_id'  => (int) $product['user_id'],
            ]);

        return redirect()->to('/inbox/' . $convId);
    }

    public function send(int $convId)
    {
        $uid = (int) session()->get('user_id');
        $this->ambilPercakapan($convId, $uid);

        if (! $this->validate(
            ['body' => 'required|max_length[1000]'],
            ['body' => ['required' => 'Pesan tidak boleh kosong.', 'max_length' => 'Pesan maksimal 1000 karakter.']]
        )) {
            return redirect()->to('/inbox/' . $convId)->with('error', $this->validator->getError('body'));
        }

        (new MessageModel())->insert([
            'conversation_id' => $convId,
            'sender_id'       => $uid,
            'body'            => trim($this->request->getPost('body')),
            'is_read'         => 0,
        ]);
        (new ConversationModel())->touchUpdated($convId);

        return redirect()->to('/inbox/' . $convId);
    }

    /** Pastikan percakapan ada dan user yang login adalah pesertanya. */
    private function ambilPercakapan(int $id, int $uid): array
    {
        $conv = (new ConversationModel())->find($id);
        if (! $conv || ((int) $conv['buyer_id'] !== $uid && (int) $conv['seller_id'] !== $uid)) {
            throw PageNotFoundException::forPageNotFound('Percakapan tidak ditemukan.');
        }

        return $conv;
    }
}
