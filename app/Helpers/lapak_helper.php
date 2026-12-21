<?php

if (! function_exists('rupiah')) {
    function rupiah($angka): string
    {
        return 'Rp' . number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('waktu_lalu')) {
    function waktu_lalu(?string $waktu): string
    {
        if (! $waktu) {
            return '';
        }
        $selisih = time() - strtotime($waktu);
        if ($selisih < 60) {
            return 'baru saja';
        }
        if ($selisih < 3600) {
            return floor($selisih / 60) . ' menit lalu';
        }
        if ($selisih < 86400) {
            return floor($selisih / 3600) . ' jam lalu';
        }
        if ($selisih < 2592000) {
            return floor($selisih / 86400) . ' hari lalu';
        }

        return date('d M Y', strtotime($waktu));
    }
}

if (! function_exists('inisial')) {
    function inisial(string $nama): string
    {
        $kata = preg_split('/\s+/', trim($nama));
        $hasil = '';
        foreach (array_slice($kata, 0, 2) as $k) {
            $hasil .= mb_strtoupper(mb_substr($k, 0, 1));
        }

        return $hasil;
    }
}

if (! function_exists('link_wa')) {
    /** Ubah nomor HP (08xx / +628xx) menjadi link WhatsApp. */
    function link_wa(string $hp): string
    {
        $angka = preg_replace('/\D+/', '', $hp);
        if (str_starts_with($angka, '0')) {
            $angka = '62' . substr($angka, 1);
        }

        return 'https://wa.me/' . $angka;
    }
}

if (! function_exists('jumlah_belum_dibaca')) {
    /** Jumlah pesan masuk yang belum dibaca oleh user yang sedang login. */
    function jumlah_belum_dibaca(): int
    {
        $uid = (int) session()->get('user_id');
        if ($uid < 1) {
            return 0;
        }

        return db_connect()->table('messages m')
            ->join('conversations c', 'c.id = m.conversation_id')
            ->where('m.is_read', 0)
            ->where('m.sender_id !=', $uid)
            ->groupStart()->where('c.buyer_id', $uid)->orWhere('c.seller_id', $uid)->groupEnd()
            ->countAllResults();
    }
}
