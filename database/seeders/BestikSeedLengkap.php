<?php

namespace Database\Seeders;

use App\Models\Kuliner;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BestikSeedLengkap extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                "nama" => "Resto Bestik Paviliun Iboe",
                "kategori" => "bestik",
                "rating" => 4.3,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Bhayangkara No.18",
                "waktu_buka" => "09:00",
                "waktu_tutup" => "21:30",
                "maps_link" => "https://www.google.com/maps/place/Resto+Bestik+Paviliun+Iboe/data=!4m7!3m6!1s0x2e7a167fb616d9c9:0x3315e0188c1454f6!8m2!3d-7.570119!4d110.8103106!16s%2Fg%2F11f0kzs8v6!19sChIJydkWtn8Wei4R9lQUjBjgFTM?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nrKFCJ7-zKP3kj1-h0it0TDUu3CpR1aBJ1Lk0LvJ4LnGovJNjhGXwzp2isYuX1isUBOrIS5-WN-GZ967AmKy3yUJsOCdwK6tN78tQi0yz99vHU2L_D2QYM7SbDs0x_nfz5vUW88-g=w426-h240-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Sumber Bestik Pak Darmo Honggowongso",
                "kategori" => "bestik",
                "rating" => 4.4,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Honggowongso No.94",
                "waktu_buka" => "17:00",
                "waktu_tutup" => "23:00",
                "maps_link" => "https://www.google.com/maps/place/Sumber+Bestik+Pak+Darmo+Honggowongso/data=!4m7!3m6!1s0x2e7a167b98768027:0x40281bab32d93cd0!8m2!3d-7.5746466!4d110.8158528!16s%2Fg%2F11css6wrlc!19sChIJJ4B2mHsWei4R0DzZMqsbKEA?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4npbz8PvHO-NVPm0AyheEjVvD5l63Tau46FB3MvVyGs9XqwnZPDymmL0bcThD03JdZLYcVfYQQs17qvYk2Hq2kmNddBdqiietVc42ZwamLmclHC1NK8DL1uXnmUD4BJGdPwaePyP=w408-h306-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/sumber-bestik-pak-darmo-honggowoso-e0c13c58-183c-48bc-ad7a-0df0484d96ed?as=gmaps"
            ],
            [
                "nama" => "Sumber Bestik Pak Darmo Jayengan",
                "kategori" => "bestik",
                "rating" => 4.4,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Dr. Rajiman No.209",
                "waktu_buka" => "18:00",
                "waktu_tutup" => "00:00",
                "maps_link" => "https://www.google.com/maps/place/Sumber+Bestik+Pak+Darmo+Jayengan/data=!4m7!3m6!1s0x2e7a167ca872ba3f:0xa42c36f2bc777225!8m2!3d-7.5733398!4d110.8186455!16s%2Fg%2F11c0rnlpv2!19sChIJP7pyqHwWei4RJXJ3vPI2LKQ?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4noUnaCxEWOJY0_VCfpYeOKOzAC8DDnqARAq53q0P0k619MgcN1k20SrLccbICYwhvUir5zxNBpO260yJsjWyMoKw1cZkOI6s3AUVbp-E5ItlZJkvLnHIchls-ARXObOnx24WuS8=w408-h544-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Harjo Bestik Pasar Kembang",
                "kategori" => "bestik",
                "rating" => 4.1,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "CRG8+VVF, JL. Dr Rajiman",
                "waktu_buka" => "18:30",
                "waktu_tutup" => "00:00",
                "maps_link" => "https://www.google.com/maps/place/Harjo+Bestik+Pasar+Kembang/data=!4m7!3m6!1s0x2e7a167c903d9953:0x53a1136eff8e6968!8m2!3d-7.5728222!4d110.8171589!16s%2Fg%2F1pzq46tl3!19sChIJU5k9kHwWei4RaGmO_24ToVM?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4npDS7dy809Y7be-wWOoar1KPfF3LxGDDCwiLow98bITdjjeWDDw-lRCWsxvC53Qzrlc8d5wYIqYYHUdGofMSQL-hJ7cMv7kqc6wvPmXBkicnkYsc32oyxlBNw7T9ONJWlma5GdFtw=w408-h306-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/warung-harjo-bestik-dan-bakmi-pasar-kembang-9ea84eee-8447-4389-81e3-751974f5e10f?as=gmaps"
            ],
            [
                "nama" => "Bestik Pak Mangun solo",
                "kategori" => "bestik",
                "rating" => 4.5,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Perintis Kemerdekaan No.77",
                "waktu_buka" => "16:00",
                "waktu_tutup" => "22:00",
                "maps_link" => "https://www.google.com/maps/place/Bestik+Pak+Mangun+solo/data=!4m7!3m6!1s0x2e7a142d34487139:0xe725612ec22588ec!8m2!3d-7.5691073!4d110.7976564!16s%2Fg%2F1hm1x8qt4!19sChIJOXFINC0Uei4R7Iglwi5hJec?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4npskOFwbuHynLM8LoHyiHtKzbc6Qe8AyhAAtsFsthcqkWL4a2yTAOp7o1bdPCc3VfBU7PTIimIIfWFJOMZhGcwas-kAlT19_G0_64AhUiezNzc1ek-Iw3kuFO1WX2UDkp3X51rM=w408-h544-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Bestik sumber rejeki pak warno kawatan",
                "kategori" => "bestik",
                "rating" => 4.5,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Moh. Yamin No.93",
                "waktu_buka" => "17:00",
                "waktu_tutup" => "23:00",
                "maps_link" => "https://www.google.com/maps/place/Bestik+sumber+rejeki+pak+warno+kawatan/data=!4m7!3m6!1s0x2e7a167a55c4f533:0x175f58e5492b4172!8m2!3d-7.5763581!4d110.8164745!16s%2Fg%2F11c5s5sj_w!19sChIJM_XEVXoWei4RckErSeVYXxc?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/p/AF1QipOx6BQ0AQ-ISStpR71QdB_tCWMJMebucgYWwuDW=w408-h306-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/bestik-sumber-rejeki-pak-warno-kawatan-serengan-6a80cbb2-a9f7-486d-94a8-e94e5aee6f2a?as=gmaps"
            ],
            [
                "nama" => "Warung Bestik Pak Pur",
                "kategori" => "bestik",
                "rating" => 4.5,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Yos Sudarso No.212",
                "waktu_buka" => "17:30",
                "waktu_tutup" => "23:00",
                "maps_link" => "https://www.google.com/maps/place/Warung+Bestik+Pak+Pur/data=!4m7!3m6!1s0x2e7a166f87ce2f39:0xb1e164c0975b4d3b!8m2!3d-7.5783809!4d110.8215584!16s%2Fg%2F11clymr6b5!19sChIJOS_Oh28Wei4RO01bl8Bk4bE?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nrxEtBsgDArKg7ttI6J4pyEVGevBrfgedtpDI-llhKMmImMyJJ0bx1lbdkErW_bh-Z9OPg2PmKzff19eEX6LXtzijI3Qve46qiwlrIzJRddFz4quGFTtm9yGLBga0hOyewB8LkT=w408-h464-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Sumber Bestik Pak Darmo Makamhaji",
                "kategori" => "bestik",
                "rating" => 4.4,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Makam H. No.413",
                "waktu_buka" => "17:00",
                "waktu_tutup" => "23:00",
                "maps_link" => "https://www.google.com/maps/place/Sumber+Bestik+Pak+Darmo+Makamhaji/data=!4m7!3m6!1s0x2e7a144b8bbbbf35:0x6b775f75353e0675!8m2!3d-7.5672443!4d110.7811899!16s%2Fg%2F11b720xbhv!19sChIJNb-7i0sUei4RdQY-NXVfd2s?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4npxL1nlimuGdGj187M5twrBq8et_e7t6o6xcfFAri3z5tqO709ghalweD6jyKHfEE4ep1RI49dji1Y5zriUIRdvM7CZQ-l9HjJKpOGAOKTJdooZsCCb30oSutyoxscI8jlOGOs=w408-h306-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/sumber-bestik-pak-darmo-934c7f1a-ae8f-4d14-8557-a881adf93f21?as=gmaps"
            ],
            [
                "nama" => "Bestik Pak Jum",
                "kategori" => "bestik",
                "rating" => 4.6,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Gatot Subroto No.272-230",
                "waktu_buka" => "18:00",
                "waktu_tutup" => "00:00",
                "maps_link" => "https://www.google.com/maps/place/Bestik+Pak+Jum/data=!4m7!3m6!1s0x2e7a16703718bb11:0x51537a60f85ab0e1!8m2!3d-7.5806005!4d110.8180901!16s%2Fg%2F11fy9p9hbr!19sChIJEbsYN3AWei4R4bBa-GB6U1E?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nqwIy0YTDZdJRYs_k9WshHM_G8qGFr9Ktr6ihr0sTjDW0TfMUz_YpvjwAoqUjciik9Vb76rtvJxDhQHIJjeNmfapLx0pefHrb5AvA35AZV2s-9LY41poXEgBQGUlQey6l1CJ03i=w408-h544-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Warung Makan Subur Bestik Mas Mul",
                "kategori" => "bestik",
                "rating" => 4.5,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Dr. Rajiman No.299-301",
                "waktu_buka" => "17:00",
                "waktu_tutup" => "00:00",
                "maps_link" => "https://www.google.com/maps/place/Warung+Makan+Subur+Bestik+Mas+Mul/data=!4m7!3m6!1s0x2e7a167c2725c549:0x24e6f7fea3f4e7af!8m2!3d-7.5719533!4d110.8136694!16s%2Fg%2F11c6vmwn6_!19sChIJScUlJ3wWei4Rr-f0o_735iQ?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4no98pI0MCrXTX3tXNHyWlGwnVa15xwIajJRwr0C2wzEIHo3JsNCe8MbOv_uGb6jvLvJUV1wyd0Itfy5bXehhMjiVgko1FOQRqr9AQ7BuowTME0hpih5JqJ91NoyfTytyTckbepf=w426-h240-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/warung-makan-subur-bestik-mas-mul-601e7e90-0474-40e2-9b7e-7fdbef3ef225?as=gmaps"
            ],
            [
                "nama" => "Harjo Bestik Pasar Legi",
                "kategori" => "bestik",
                "rating" => 4.3,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Sutan Syahrir No.210",
                "waktu_buka" => "18:00",
                "waktu_tutup" => "00:00",
                "maps_link" => "https://www.google.com/maps/place/Harjo+Bestik+Pasar+Legi/data=!4m7!3m6!1s0x2e7a17e7e4b9c507:0xb6c15895294fef33!8m2!3d-7.5636134!4d110.8245042!16s%2Fg%2F11hdzcrjq4!19sChIJB8W55OcXei4RM-9PKZVYwbY?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nom9fRMUw1pgg_6C_p5aFkEOPUiP0FYcgqCsKBlf70lLqU07Y9JADoqGG4gjqNbiSW2VRLE2c3PdyhKdx7o3eNuiE-rMEPo2dDlkJfKWXBaTBdlgcIMm4wSUiGLFnDH2skPFVO6Pw=w408-h306-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Harjo Bestik Pasar Gading",
                "kategori" => "bestik",
                "rating" => 4.6,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Kios No. 15, Pasar Gading, Jl. Veteran",
                "waktu_buka" => "18:00",
                "waktu_tutup" => "00:00",
                "maps_link" => "https://www.google.com/maps/place/Harjo+Bestik+Pasar+Gading/data=!4m7!3m6!1s0x2e7a170501b1c72f:0x489bd12a8fd260c7!8m2!3d-7.5836139!4d110.8264341!16s%2Fg%2F11hfx6hjy9!19sChIJL8exAQUXei4Rx2DSjyrRm0g?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nqf_SurWGMrL2HwU2AC9o34VpGwqcM_0Sa-JsiOZT7M2q94SRDfc3PMEcb_W5FAqM2mj4ELM1dmyuSlXIusPQiHGOlwxeee5f50XLuc-casp_OYCfAi-i5lwLZAMIadOubtknRr=w408-h725-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/harjo-bestik-cab-gading-veteran-d3e5f75d-4f98-46a3-bab8-8f92a91aa909?as=gmaps"
            ],
            [
                "nama" => "Bestik Pak Kumis Widuran",
                "kategori" => "bestik",
                "rating" => 4.5,
                "harga_min" => 1000,
                "harga_max" => 25000,
                "lokasi" => "JL Sutan Syahrir Widuran",
                "waktu_buka" => "17:00",
                "waktu_tutup" => "22:00",
                "maps_link" => "https://www.google.com/maps/place/Bestik+Pak+Kumis+Widuran/data=!4m7!3m6!1s0x2e7a168ad2cdef0b:0xad2c12b2817a620a!8m2!3d-7.5650072!4d110.8291254!16s%2Fg%2F11bc7nrrbs!19sChIJC-_N0ooWei4RCmJ6gbISLK0?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nqPPkfDUxXS6xfGVS0w7V26TuxGJYvfB3tXjE-WmpJz65noodiyXM6pHDvH6ojf1m3eDXtYtsPiNiO1XIACKCFqBa-5zr-cbqr4ukcSCHAUQ5HGR3XCxLdoMZGJ0kP_IIYRIKyd=w408-h544-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/bestik-pak-kumis-banjarsari-601c5180-a9a1-4eff-977a-90a48c3f23f5?as=gmaps"
            ],
            [
                "nama" => "Bestik Sumber Rejeki P. Warno (cabang kawatan)",
                "kategori" => "bestik",
                "rating" => 4.0,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Sutan Syahrir No.14",
                "waktu_buka" => "17:00",
                "waktu_tutup" => "23:00",
                "maps_link" => "https://www.google.com/maps/place/Bestik+Sumber+Rejeki+P.+Warno+%28cabang+kawatan%29/data=!4m7!3m6!1s0x2e7a17a080b4b79d:0x3de46378d5dc4664!8m2!3d-7.5659846!4d110.8326394!16s%2Fg%2F11hyj_5n0d!19sChIJnbe0gKAXei4RZEbc1Xhj5D0?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nql18P1Sny3xSdzuPbiuFyboCl8T8DalPH6VGJOyoXfP71cVabC0wSruVobKerVwEF_EezW62lRWo6itRKzA9jDAOB5z1AVHLQSQKJJd2QBkK7DGA9YLAweC_koa2KJexN2GeAu=w408-h544-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/bestik-sumber-rejeki-jebres-307fd646-da8d-4e26-8f25-2dc62d1cd06c?as=gmaps"
            ],
            [
                "nama" => "Harjo Bestik Dan Bakmi Nonongan",
                "kategori" => "bestik",
                "rating" => 4.1,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Yos Sudarso No.9",
                "waktu_buka" => "17:00",
                "waktu_tutup" => "00:00",
                "maps_link" => "https://www.google.com/maps/place/Harjo+Bestik+Dan+Bakmi+Nonongan/data=!4m7!3m6!1s0x2e7a1663c04bc067:0xbeef4377e8989878!8m2!3d-7.5717492!4d110.8241745!16s%2Fg%2F11csqd4v2f!19sChIJZ8BLwGMWei4ReJiY6HdD774?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4npzcg0RW4L3Pv9171sVzuxcK23_YOpsRyh2vweIE8Wi4-ZRho-oO2Iv3_lQSapCvNOpND33JaWSxuQEwPEHuEsWcPnkVUx--zi1Qr-MR8v7eyiXJ6M1lLnrrubkx5bhVITALUIF6Q=w408-h544-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/harjo-bestik-dan-bakmi-nonongan-yos-sudarso-b9f11d6e-871f-4677-9816-896b1a985bc7?as=gmaps"
            ],
            [
                "nama" => "Griya Dhahar Paris (Bestik, Selat Solo, Sup, Es)",
                "kategori" => "bestik",
                "rating" => 4.5,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Mertolulutan No.12",
                "waktu_buka" => "07:00",
                "waktu_tutup" => "18:00",
                "maps_link" => "https://www.google.com/maps/place/Griya+Dhahar+Paris+%28Bestik,+Selat+Solo,+Sup,+Es%29/data=!4m7!3m6!1s0x2e7a17d9bf0deda5:0x2774bf36edefea86!8m2!3d-7.5666037!4d110.8365312!16s%2Fg%2F11kmvhp2jy!19sChIJpe0Nv9kXei4Rhurv7Ta_dCc?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/p/AF1QipMVB5htfnpPOHMCQGw-iebQnyFASVcUQs86y7AV=w408-h244-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/griya-dhahar-paris-bestik-selat-sup-es--43048478-ed00-462d-a1e9-a838459bad40?as=gmaps"
            ],
        ];
        Kuliner::insert($data);
    }
}
