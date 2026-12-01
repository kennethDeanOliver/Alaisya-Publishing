<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'slug' => "memahami-trauma-psikologis-pada-korban-kekerasan-seksual",
                'title' => "Memahami Trauma Psikologis pada Korban Kekerasan Seksual",
                'category' => "Psikologi",
                'author' => "Yurika Fauzia Wardhani, S.Psi., M.Psi., Psikolog",
                'date' => '25 November 2026',
                'excerpt' => "Kekerasan seksual dapat meninggalkan dampak yang tidak selalu terlihat. Ketika luka fisik mulai pulih, pengalaman traumatis masih mungkin membekas dan memengaruhi pikiran, perasaan, serta aktivitas sehari-hari korban. Dampak ini dapat dialami oleh siapa pun, termasuk anak-anak dan remaja.",
                'content' => "Kekerasan seksual dapat meninggalkan dampak yang tidak selalu terlihat. Ketika luka fisik mulai pulih, pengalaman traumatis masih mungkin membekas dan memengaruhi pikiran, perasaan, serta aktivitas sehari-hari korban. Dampak ini dapat dialami oleh siapa pun, termasuk anak-anak dan remaja.\n
                    Dalam artikel Gangguan Stres Pasca Trauma pada Korban Pelecehan Seksual dan Perkosaan, Wardhani dan Lestari (2007) menjelaskan bahwa sebagian korban dapat mengalami gangguan stres pascatrauma atau Post-Traumatic Stress Disorder (PTSD). Kondisi ini berkaitan dengan pengalaman traumatis yang sangat menekan dan dapat mengganggu kehidupan seseorang.\n
                    Ketika pengalaman traumatis terus membayangi\n
                    Respons setiap orang terhadap trauma tidak selalu sama. Sebagian korban mungkin mengalami ingatan yang muncul berulang kali, mimpi buruk, atau perasaan seolah-olah kejadian tersebut terulang kembali. Ada pula yang berusaha menghindari orang, tempat, percakapan, atau situasi yang mengingatkan mereka pada pengalaman itu.\n
                    Trauma juga dapat memengaruhi kondisi emosional dan fisik. Korban mungkin merasa cemas, mudah terkejut, sulit tidur, mudah marah, atau kesulitan berkonsentrasi. Pada sebagian orang, pengalaman tersebut juga dapat disertai perasaan bersalah, menarik diri dari lingkungan, dan kehilangan minat terhadap aktivitas yang sebelumnya disukai.\n
                    Gejala-gejala tersebut tidak berarti korban lemah atau sengaja berlarut-larut dalam pengalaman masa lalu. Reaksi terhadap trauma dapat menjadi bagian dari respons seseorang setelah mengalami peristiwa yang sangat menyakitkan. Karena itu, korban perlu dipahami dan didukung, bukan disalahkan.\n
                    Pemulihan membutuhkan dukungan\n
                    Pemulihan dari trauma merupakan proses yang dapat berbeda pada setiap orang. Artikel Wardhani dan Lestari menekankan pentingnya bantuan profesional, baik secara psikologis maupun medis sesuai kebutuhan. Pendampingan perlu dilakukan dengan cara yang tepat agar korban tidak mengalami tekanan tambahan selama proses pemulihan.\n
                    Dukungan dari orang-orang terdekat juga berperan penting. Mendengarkan tanpa menghakimi, menghormati batasan korban, serta tidak memaksanya untuk menceritakan pengalaman sebelum ia siap dapat membantu menciptakan rasa aman. Korban juga perlu mengetahui bahwa ia tidak harus menghadapi dampak trauma seorang diri.\n
                    Apabila seseorang mengalami kesulitan yang menetap atau mulai mengganggu kegiatan sehari-hari, mencari bantuan psikolog atau tenaga profesional kesehatan mental dapat menjadi langkah yang berarti. Penanganan yang sesuai dapat membantu korban memahami reaksinya dan menemukan cara untuk menghadapi gejala yang dialami.\n
                    Korban berhak merasa aman dan didukung\n
                    Trauma akibat kekerasan seksual bukanlah kesalahan korban. Proses pemulihan tidak seharusnya dibebankan hanya kepada korban, melainkan perlu disertai dukungan lingkungan yang aman dan responsif. Dengan pendampingan yang tepat, korban dapat memperoleh ruang untuk pulih dan kembali menjalani kehidupannya.\n
                    Artikel ini dirangkum dari Wardhani, Y. F., & Lestari, W. (2007). \"Gangguan Stres Pasca Trauma pada Korban Pelecehan Seksual dan Perkosaan.\" 
                ",
                'image' => null,
                'read_time' => "Bacaan 2 menit",
                'featured' => true,
            ]
        ];

        foreach ($articles as $article) {
            Article::create($article);
        }
    }
}