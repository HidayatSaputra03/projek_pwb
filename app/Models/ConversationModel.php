<?php

namespace App\Models;

use CodeIgniter\Model;

class ConversationModel extends Model
{
    protected $table         = 'conversations';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['product_id', 'buyer_id', 'seller_id'];
    protected $useTimestamps = true;

    /** Semua percakapan milik user (sebagai pembeli atau penjual), terbaru di atas. */
    public function forUser(int $uid): array
    {
        $rows = $this->db->table('conversations c')
            ->select('c.*, p.title AS product_title, p.price AS product_price, p.image AS product_image,
                (SELECT body FROM messages m WHERE m.conversation_id = c.id ORDER BY m.id DESC LIMIT 1) AS last_body,
                (SELECT COUNT(*) FROM messages m2 WHERE m2.conversation_id = c.id AND m2.sender_id <> ' . $uid . ' AND m2.is_read = 0) AS unread', false)
            ->join('products p', 'p.id = c.product_id')
            ->groupStart()->where('c.buyer_id', $uid)->orWhere('c.seller_id', $uid)->groupEnd()
            ->orderBy('c.updated_at', 'DESC')
            ->orderBy('c.id', 'DESC')
            ->get()->getResultArray();

        if ($rows === []) {
            return [];
        }

        // ambil nama lawan bicara
        $ids = [];
        foreach ($rows as $r) {
            $ids[] = (int) ($r['buyer_id'] == $uid ? $r['seller_id'] : $r['buyer_id']);
        }
        $users = [];
        foreach ((new UserModel())->whereIn('id', array_unique($ids))->findAll() as $u) {
            $users[$u['id']] = $u['name'];
        }
        foreach ($rows as &$r) {
            $r['other_id']   = (int) ($r['buyer_id'] == $uid ? $r['seller_id'] : $r['buyer_id']);
            $r['other_name'] = $users[$r['other_id']] ?? 'Pengguna';
        }

        return $rows;
    }

    public function touchUpdated(int $id): void
    {
        $this->db->table('conversations')->where('id', $id)->update(['updated_at' => date('Y-m-d H:i:s')]);
    }
}
