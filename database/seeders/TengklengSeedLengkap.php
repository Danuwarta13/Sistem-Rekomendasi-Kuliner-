<?php

namespace Database\Seeders;

use App\Models\Kuliner;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TengklengSeedLengkap extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                "nama" => "Warung Tengkleng Mbak Diah",
                "kategori" => "tengkleng",
                "rating" => 4.3,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "CR45+QJ9, Jl. Tj. Anom, RT.01/RW.05",
                "waktu_buka" => "10:00",
                "waktu_tutup" => "21:00",
                "maps_link" => "https://www.google.com/maps/place/Warung+Tengkleng+Mbak+Diah/data=!4m7!3m6!1s0x2e7a160c4fb93283:0x5c8ba308f4064ada!8m2!3d-7.5916633!4d110.8159468!16s%2Fg%2F1hm1rq78f!19sChIJgzK5TwwWei4R2koG9Aiji1w?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4npO8hfB4jmoz3doJMfJLUs6s3svVEOjmpD5MU2YgSrxv6U4l1VsGGXmswEnRX90QD9EdSi5XQbDs5d8ua9Cj7C4yER57-j_UcXqNCEukje8l-pecGT6ioqDsqzU4Uiil9Qwh8g=w426-h240-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Warung Makan Tengkleng Barokah",
                "kategori" => "tengkleng",
                "rating" => 4.5,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "CRC8+V2R, Jl. Honggowongso",
                "waktu_buka" => "10:30",
                "waktu_tutup" => "16:00",
                "maps_link" => "https://www.google.com/maps/place/Warung+Makan+Tengkleng+Barokah/data=!4m7!3m6!1s0x2e7a1677463a489f:0xab325260efa32ba3!8m2!3d-7.5777574!4d110.8150182!16s%2Fg%2F11c0rnstxn!19sChIJn0g6RncWei4Royuj72BSMqs?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nqkWLWsvhgOe3tJ1kaZN0-FyDIZ6pK69iRLzs4XRuExsBiNsJAlXiZiwuthMnBkpZT43kTqdaf7CUOurBEQloXZ9x7Jdpk3dWa6pNhpCk9JKLHh3b5jDVO9HdKy7aTO8UngOzRDMQ=w408-h544-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => 'Tengkleng Solo Bu Jito "Dlidir" by PAWON 24 JAM',
                "kategori" => "tengkleng",
                "rating" => 4.3,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Kolonel Sugiyono No.67",
                "waktu_buka" => "01:00",
                "waktu_tutup" => "00:00",
                "maps_link" => "https://www.google.com/maps/place/Tengkleng+Solo+Bu+Jito+%22Dlidir%22+by+PAWON+24+JAM/data=!4m7!3m6!1s0x2e7a16bdb8689025:0x69cd0f3875ffa2c0!8m2!3d-7.5457468!4d110.8239059!16s%2Fg%2F11b72mzx1y!19sChIJJZBouL0Wei4RwKL_dTgPzWk?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/p/AF1QipNofuxkf7sAy1CAKHzkox7iwCGriQPxfNdhKHFf=w426-h240-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Sate Kambing & Tengkleng Rica Rica Pak Manto",
                "kategori" => "tengkleng",
                "rating" => 4.4,
                "harga_min" => 50000,
                "harga_max" => 75000,
                "lokasi" => "Jl. Honggowongso No.36",
                "waktu_buka" => "07:30",
                "waktu_tutup" => "20:00",
                "maps_link" => "https://www.google.com/maps/place/Sate+Kambing+%26+Tengkleng+Rica+Rica+Pak+Manto/data=!4m7!3m6!1s0x2e7a167d03ffec89:0x911adba0492fc411!8m2!3d-7.5705567!4d110.8168519!16s%2Fg%2F11b6t7z_mt!19sChIJiez_A30Wei4REcQvSaDbGpE?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nrlbozmlTkMpXPYAGiMdHfd5_Zit3eWbss2nGtWyRbTNGwA_Hdqvw-3dXDjxL06krJMnbs7uKV40DD9uNFDIfIF0Yl6vBht2DagyotmDwgQDdRnYG6wI7PrAUdnCcC7GiM20BE6=w408-h306-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/sate-kambing-pak-manto-bfec0b47-793e-4ff9-bf7c-3a4f86a0f7ca?as=gmaps"
            ],
            [
                "nama" => "Tengkleng Kambing Bu Pon",
                "kategori" => "tengkleng",
                "rating" => 4.4,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Shelter Lojiwetan, Jl. Kapten Mulyadi",
                "waktu_buka" => "09:00",
                "waktu_tutup" => "15:30",
                "maps_link" => "https://www.google.com/maps/place/Tengkleng+Kambing+Bu+Pon/data=!4m7!3m6!1s0x2e7a165e3f7dd865:0xe7c74db6fdf30639!8m2!3d-7.571246!4d110.832932!16s%2Fg%2F11c31074pq!19sChIJZdh9P14Wei4ROQbz_bZNx-c?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4npcCfQB8hcIQ5dzXUVClXe_Bz6FaKqisIAoxOmdTp-x2fe926HE1e64R4Z0NAzHzCBk_DKjSpXPoUg_GxvdxBiPU10ER7Q6IiJA8Qez6_OB38T31Ii97_-XVDRwSGPXC9zrmprD=w408-h306-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Tengkleng Mbak Diah kerten",
                "kategori" => "tengkleng",
                "rating" => 4.1,
                "harga_min" => 50000,
                "harga_max" => 75000,
                "lokasi" => "CQVW+JRG",
                "waktu_buka" => "09:00",
                "waktu_tutup" => "21:00",
                "maps_link" => "https://www.google.com/maps/place/Tengkleng+Mbak+Diah+kerten/data=!4m7!3m6!1s0x2e7a159a266faa2d:0x41b55e99c9950bdd!8m2!3d-7.5559414!4d110.7970912!16s%2Fg%2F11g0gdwl0l!19sChIJLapvJpoVei4R3QuVyZletUE?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nrY5YdTWRODRjM4vjzhqtR3KyT-f1TJ1kgEcwUzefFO0KgcYhivSeXYrC_0VwQ5IE2Mh9fzUGpnMckHys5Tm99qp0KtpxIZaCZ-h4uAsAUThcnl7axUa15izI5eIYdIM3qKIpRu=w426-h240-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Tengkleng pak Dar Sriwedari",
                "kategori" => "tengkleng",
                "rating" => 4.6,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Kebangkitan Nasional",
                "waktu_buka" => "09:00",
                "waktu_tutup" => "14:00",
                "maps_link" => "https://www.google.com/maps/place/Tengkleng+pak+Dar+Sriwedari/data=!4m7!3m6!1s0x2e7a177d05fd06c9:0x3cc1884da07ce91!8m2!3d-7.569357!4d110.8114253!16s%2Fg%2F11fkr27cql!19sChIJyQb9BX0Xei4Rkc4H2oQYzAM?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/p/AF1QipPctt9qZvD6jasXrZZUY5cUdUCPiI-jHZ4ZWBna=w408-h544-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Tengkleng Ajaib",
                "kategori" => "tengkleng",
                "rating" => 4.5,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "CRCQ+87R",
                "waktu_buka" => "08:00",
                "waktu_tutup" => "15:00",
                "maps_link" => "https://www.google.com/maps/place/Tengkleng+Ajaib/data=!4m7!3m6!1s0x2e7a17ce71f8bf4f:0xc709c6fcbcc920d4!8m2!3d-7.5791423!4d110.8381323!16s%2Fg%2F11f6jbz02_!19sChIJT7_4cc4Xei4R1CDJvPzGCcc?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4np6WNO2Hk1FdXJ_up1i0ict5tqqLmtCiIzjNZjWQFUVLHVRVxSAyfYdUTD1yIYXcZLF_CbbLyDxWwHb0KRpnW3SX_lK60W49-v19wWA5LhaMIkBD4vI2GsawJh8tccfJV4Z3XiaTA=w408-h544-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Tengkleng dan Rawon Mas Babo",
                "kategori" => "tengkleng",
                "rating" => 4.8,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Manyar No.5",
                "waktu_buka" => "09:00",
                "waktu_tutup" => "19:00",
                "maps_link" => "https://www.google.com/maps/place/Tengkleng+dan+Rawon+Mas+Babo/data=!4m7!3m6!1s0x2e7a1523d2024f4d:0xb03f4ad3949447d5!8m2!3d-7.5566416!4d110.7986912!16s%2Fg%2F11nwb7d6wp!19sChIJTU8C0iMVei4R1UeUlNNKP7A?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/p/AF1QipNVWC8rVqc2h33qPrmK9_KGjX3QioQecwLrqxCw=w533-h240-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/tengkleng-dan-rawon-mas-babo-f09a5c2d-7f49-451a-999a-27e25f9f4120?as=gmaps"
            ],
            [
                "nama" => "Tengkleng Yu Tentrem",
                "kategori" => "tengkleng",
                "rating" => 4.5,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "FR3H+6VC Kampung Ngadisono, Jl. Letjen Sutoyo",
                "waktu_buka" => "10:00",
                "waktu_tutup" => "14:00",
                "maps_link" => "https://www.google.com/maps/place/Tengkleng+Yu+Tentrem/data=!4m7!3m6!1s0x2e7a16c016cc7823:0x6a166dc93deb50f3!8m2!3d-7.5469465!4d110.8296323!16s%2Fg%2F1pzpl9ttp!19sChIJI3jMFsAWei4R81DrPcltFmo?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nqOMcxks1WN6GA5T-A50kZF39mgE2A4ze4hi-fVmTyP_4IZM6y8GZTv_Vjx6dLxMha2jNW0-dH2aeJE41VbaWTvBC-LDQ4JIO09CDVjIbfZCsm3vRssYc9W9XcdwEmGbYvJjrNf=w426-h240-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Tengkleng Klewer Bu Edi",
                "kategori" => "tengkleng",
                "rating" => 4.2,
                "harga_min" => 50000,
                "harga_max" => 75000,
                "lokasi" => "PASAR KLEWER SOLO, Jl. DR. Radjiman",
                "waktu_buka" => "12:00",
                "waktu_tutup" => "15:30",
                "maps_link" => "https://www.google.com/maps/place/Tengkleng+Klewer+Bu+Edi/data=!4m7!3m6!1s0x2e7a16668997c32d:0x61f4dfcd8cd173d7!8m2!3d-7.574966!4d110.8273845!16s%2Fg%2F1pzy67zkd!19sChIJLcOXiWYWei4R13PRjM3f9GE?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4no_n6EoCBMmHURbpWsxynFuQrwyXWUlX0ELFwaxOA2KAw7BWI61344To55l45Xy0TAGlA4qTVOXc9b47orcl5SGWwbo8pouHKTWMweC9tC8BdZmHTm7ohfw04-1KubiB-7ecP_isA=w408-h306-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Tengkleng Bu Gondo",
                "kategori" => "tengkleng",
                "rating" => 4.5,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Letjen Suprapto No.35",
                "waktu_buka" => "09:00",
                "waktu_tutup" => "15:00",
                "maps_link" => "https://www.google.com/maps/place/Tengkleng+Bu+Gondo/data=!4m7!3m6!1s0x2e7a1421c04c07bf:0x8c3266c1e2827c80!8m2!3d-7.5497202!4d110.8033243!16s%2Fg%2F11b6_jbrh1!19sChIJvwdMwCEUei4RgHyC4sFmMow?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4npVpHW2AoAEoQq7URDaDfRO_3GO_HJiqTvXfvLBhxrEWP55Q3TsHfjg8x1kkY4SavQiMFMkGesNWf9a-scZ4skIj2aTDWXfPIuNXJUKeArz2xf84sRQdnnBFoMVmn4qL1DLKcVFfA=w426-h240-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Tengkleng dan sate Bu jito dlidir,Gebang",
                "kategori" => "tengkleng",
                "rating" => 4.4,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Bromo Raya No.2",
                "waktu_buka" => "08:00",
                "waktu_tutup" => "20:00",
                "maps_link" => "https://www.google.com/maps/place/Tengkleng+dan+sate+Bu+jito+dlidir,Gebang/data=!4m7!3m6!1s0x2e7a16b6ceddd18d:0x87c3f67ed3758665!8m2!3d-7.5337496!4d110.8259764!16s%2Fg%2F11d_bhw_vt!19sChIJjdHdzrYWei4RZYZ10372w4c?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/p/AF1QipMwm1u573luz72qT7m0M5gr59qGuW80GMFegxbI=w408-h544-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/warung-tengkleng-dan-sate-bu-jito-dlidir-gebang-kolonel-sugiono-2a652f5e-79dd-4ac3-928f-fc78e7669c11?as=gmaps"
            ],
            [
                "nama" => "Tengkleng Bu Jito Ndlidir",
                "kategori" => "tengkleng",
                "rating" => 4.4,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Raya Songgo Langit No.2",
                "waktu_buka" => "08:00",
                "waktu_tutup" => "21:00",
                "maps_link" => "https://www.google.com/maps/place/Tengkleng+Bu+Jito+Ndlidir/data=!4m7!3m6!1s0x2e7a151a58237c33:0xf3dd6de19b5c1edf!8m2!3d-7.5822157!4d110.7837983!16s%2Fg%2F11g4cgv1zn!19sChIJM3wjWBoVei4R3x5cm-Ft3fM?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4np6145oJhZ3FR7xEOpCyQi9PoMP-5E6OaLKKABkrwQUDU2_gTbRBL0VZAqRkzFYYFgSmACkS0rEbYs5UPWk1UVwH4P5jFlFwS6nAB1aPpeYSy-r1nEB_jUlpiXJn9-4X_kQEgAUow=w408-h408-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Tengkleng Solo \"MAS KER\" di colomadu",
                "kategori" => "tengkleng",
                "rating" => 4.6,
                "harga_min" => 50000,
                "harga_max" => 75000,
                "lokasi" => "Jl. Adisumarmo RT.08/RW.01 Trowangsan",
                "waktu_buka" => "10:01",
                "waktu_tutup" => "17:00",
                "maps_link" => "https://www.google.com/maps/place/Tengkleng+Solo+%22MAS+KER%22+di+colomadu/data=!4m7!3m6!1s0x2e7a1481de8423d3:0x17d7352868eb4b83!8m2!3d-7.5304883!4d110.7556371!16s%2Fg%2F11f54qs304!19sChIJ0yOE3oEUei4Rg0vraCg11xc?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nop5uDCNpvFNTA7O1r-gyFC8XZjyPCpEmbP0UQZIzWMB4TFCK0uq-YjFurceESbvADbpiLAJQc_ACFUmKkIpMK7t-0ONdybIMHg6MlATyuWlXxX5fUaH1RSLOQHCvuqlJ6pv3D_=w426-h240-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Tengkleng Bu Suyek",
                "kategori" => "tengkleng",
                "rating" => 3.9,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Utara Pasar Besar No.34",
                "waktu_buka" => "09:00",
                "waktu_tutup" => "20:00",
                "maps_link" => "https://www.google.com/maps/place/Tengkleng+Bu+Suyek/data=!4m7!3m6!1s0x2e7a165fe1dd13e1:0x15effdd2e8d5fe80!8m2!3d-7.5687068!4d110.831489!16s%2Fg%2F11c0xhj8c3!19sChIJ4RPd4V8Wei4RgP7V6NL97xU?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nqxRohrpMFNarxwcpUTbJ-kAYm2rtV_ySqBhzfqKz73CfKvVkVoJ5zLr1zGJuiqeiDRNHaBKccHkpsaeCEU0yNEb_jOqF0vR1ZTJnzWtLfqDAI4tU_Srv5lpqvmStGP4s-Pm0yt=w408-h545-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Tengkleng Sapi Mbak Amik",
                "kategori" => "tengkleng",
                "rating" => 4.5,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Slamet Riyadi No.7",
                "waktu_buka" => "09:00",
                "waktu_tutup" => "21:00",
                "maps_link" => "https://www.google.com/maps/place/Tengkleng+Sapi+Mbak+Amik/data=!4m7!3m6!1s0x2e7a14f9cc9c6f97:0x4acc10f8e52804ad!8m2!3d-7.5619088!4d110.7568128!16s%2Fg%2F11c7t0x6t2!19sChIJl2-czPkUei4RrQQo5fgQzEo?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nq-wY-A9nbYizs_j-q0ZGw8WK0O0KoxvVsG1psTsV8hOpPQoQqNvpXPD0JYdCY0YYYBonE0q7lE6vPiXCRIj7cCu0pxCLHmjoQvpjdlu8v2MTakj0JaH94xay7QnH9KJLDssVp71w=w426-h240-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Warung makan tengkleng barokah ( bang ocid )",
                "kategori" => "tengkleng",
                "rating" => 4.6,
                "harga_min" => 50000,
                "harga_max" => 75000,
                "lokasi" => "CR6F+FHV, Unnamed Road",
                "waktu_buka" => "09:00",
                "waktu_tutup" => "18:00",
                "maps_link" => "https://www.google.com/maps/place/Warung+makan+tengkleng+barokah+%28+bang+ocid+%29/data=!4m7!3m6!1s0x2e7a17a99a6cc4ed:0x48c0f71e803bde2c!8m2!3d-7.5887689!4d110.8239208!16s%2Fg%2F11gyy88t7h!19sChIJ7cRsmqkXei4RLN47gB73wEg?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4no248dzq4SWG2GOT8uHNC20_ybGCABv2fr17rNtd3ebiOeIw828CymbhZsSvHbU6HtqTHAlryov3CRsryEva1pXtYdY6B6QdV1oydfIVPS2pI9v58fQ8FiD9Me_DXf49cOsrwZJ=w408-h544-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Warung makan tengkleng barokah",
                "kategori" => "tengkleng",
                "rating" => 4.8,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Gatot Subroto No.200",
                "waktu_buka" => "10:00",
                "waktu_tutup" => "17:00",
                "maps_link" => "https://www.google.com/maps/place/Warung+makan+tengkleng+barokah/data=!4m7!3m6!1s0x2e7a17007571998d:0x7c6ee9cf6c46d2e2!8m2!3d-7.5783255!4d110.8190026!16s%2Fg%2F11y6dr2vtk!19sChIJjZlxdQAXei4R4tJGbM_pbnw?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4notcXSNwi4mCi0l9rDAK-MJZULo_qdgsgchjL6KtQADQGgQUgMchLEgpom9X_lyf9Ab5llCd1_RqKhZJ0s9amPZbjcBDvTtGO7OkQHBCDGL0XN4ZvTH7i3uBr1w07iV_rUVVl9N=w533-h240-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Tengkleng Kambing Bu Minah",
                "kategori" => "tengkleng",
                "rating" => 4.9,
                "harga_min" => 1000,
                "harga_max" => 25000,
                "lokasi" => "Jl. Adi Sumarmo No.1",
                "waktu_buka" => "09:00",
                "waktu_tutup" => "17:00",
                "maps_link" => "https://www.google.com/maps/place/Tengkleng+Kambing+Bu+Minah/data=!4m7!3m6!1s0x2e7a17aa2dd3e22f:0x31a53d50fd177827!8m2!3d-7.5469726!4d110.8207162!16s%2Fg%2F11ft0lpf6r!19sChIJL-LTLaoXei4RJ3gX_VA9pTE?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nqLmtY32x6v6-nhSM8mxo2Bz_EZQ19Bk-zZU9qWZsuAOPOCQ98drA96huS4l8HGtePFF9qwdGopeKI0hqs5ApXgz0QmZ7olJrEbHsjgv4T7O42gsITaNUTHdEBFgFWlL57yBHro=w408-h544-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Tengkleng mbak Yanti",
                "kategori" => "tengkleng",
                "rating" => 4.5,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Kapten Mulyadi No.105",
                "waktu_buka" => "10:00",
                "waktu_tutup" => "16:00",
                "maps_link" => "https://www.google.com/maps/place/Tengkleng+mbak+Yanti/data=!4m7!3m6!1s0x2e7a1751825d52c1:0xf1a691b11b553806!8m2!3d-7.5737922!4d110.8330547!16s%2Fg%2F11hn58y45q!19sChIJwVJdglEXei4RBjhVG7GRpvE?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nr7alaqmGqAHgHuTs4J0EKLb-RUW_MlUoZSrws4iRgbl1H8O0Kl5RX5EcTYKQXFYx8rQir48wMC2bfyFzrQP6947kkLV-obJcyH549SC535NmsmoJMAZz3DVUAvw81OaHeMO_J5lw=w408-h544-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Tengkleng Bu Lastri 354 (sate Aselabar Jurug solo)",
                "kategori" => "tengkleng",
                "rating" => 4.9,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Maospati - Solo",
                "waktu_buka" => "09:00",
                "waktu_tutup" => "21:00",
                "maps_link" => "https://www.google.com/maps/place/Tengkleng+Bu+Lastri+354+%28sate+Aselabar+Jurug+solo%29/data=!4m7!3m6!1s0x2e7a17daf8936769:0xe1d58e26ba326aca!8m2!3d-7.565933!4d110.8634233!16s%2Fg%2F11gh94zhd3!19sChIJaWeT-NoXei4RymoyuiaO1eE?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nphRIpBf_01FLNAsVNdeJI7_KEjWVtvrALaqBVnOIHilc0aKUwIa2E6znc23z118_YeeIhNd1FLJr0kMCWdqNNpuBGOzcYQ7j3z_rmfUdJiZHlxNAjIFOlrjS4D--sCjy1KIBPhI4Wr7sOX=w408-h725-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Tengkleng Kambing",
                "kategori" => "tengkleng",
                "rating" => 4.6,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "9VMC+PMH",
                "waktu_buka" => "09:00",
                "waktu_tutup" => "20:00",
                "maps_link" => "https://www.google.com/maps/place/Tengkleng+Kambing/data=!4m7!3m6!1s0x2e7a3d65ead822ed:0x2aa8e20e53365643!8m2!3d-7.6156886!4d110.8717325!16s%2Fg%2F11gx_nd12v!19sChIJ7SLY6mU9ei4RQ1Y2Uw7iqCo?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nryw3_CEG--U10I2IY8QskJDD376zvGaUNUkIr-lhh45rUYku8IM3516RM7a-FyvnQgl9ywQSWCv4olRtfqj3J1AfFeqIUlJ69ZqVZ41Zeb-NHircY8j4F0LbeqGfW36qSRq20npA=w408-h725-k-no",
                "link_pesan" => ""
            ]
        ];
        Kuliner::insert($data);
    }
}