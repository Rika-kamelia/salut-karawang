<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chatbot;

class ChatbotController extends Controller
{
    public function getReply(Request $request)
    {
        $message = strtolower(trim($request->input('message')));

        $synonyms = [
            'jurusan' => ['jurusan', 'prodi', 'program studi', 'studi'],
            'biaya' => ['biaya', 'harga', 'uang kuliah', 'ukt', 'pembayaran'],
            'pendaftaran' => ['daftar', 'pendaftaran', 'registrasi', 'cara masuk'],
            'ujian' => ['ujian', 'tes', 'test', 'exam'],
            'pembelajaran' => ['belajar', 'pembelajaran', 'kuliah', 'kelas', 'online'],
            'salut' => ['salut', 'ut', 'universitas terbuka'],
            'beasiswa' => ['beasiswa', 'bantuan', 'subsidi', 'prestasi'],
            'alamat' => ['alamat', 'lokasi', 'tempat'],
            'fasilitas' => ['fasilitas', 'sarana', 'prasarana'],
            'benefit' => ['benefit', 'keuntungan', 'alasan', 'kenapa', 'keunggulan'],
        ];

        $chat = null;

        // cari kecocokan berdasarkan sinonim
        foreach ($synonyms as $main => $relatedWords) {
            foreach ($relatedWords as $word) {
                if (str_contains($message, $word)) {
                    $chat = Chatbot::whereRaw("LOWER(keyword) LIKE ?", ["%$main%"])->first();
                    if ($chat) break 2;
                }
            }
        }

        // kalau belum ketemu, coba cari langsung
        if (!$chat) {
            $chat = Chatbot::whereRaw("LOWER(keyword) LIKE ?", ["%$message%"])->first();
        }

        // kalau masih belum ketemu, coba ambil kata satu-satu
        if (!$chat) {
            $words = explode(' ', $message);
            foreach ($words as $word) {
                $chat = Chatbot::whereRaw("LOWER(keyword) LIKE ?", ["%$word%"])->first();
                if ($chat) break;
            }
        }

        // hasil akhir
        if ($chat) {
            // Tambahkan line break agar lebih rapi di UI
            $reply = nl2br(e($chat->jawaban));
        } else {
            $reply = "😅 Maaf, saya belum memahami pertanyaan itu.<br><br>"
                   . "💡 Coba tanya dengan kata seperti:<br>"
                   . "• *jurusan*<br>"
                   . "• *biaya*<br>"
                   . "• *pendaftaran*<br>"
                   . "• *ujian*<br>"
                   . "• *beasiswa*";
        }

        return response()->json(['reply' => $reply], 200, [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
