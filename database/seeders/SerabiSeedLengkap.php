<?php

namespace Database\Seeders;

use App\Models\Kuliner;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SerabiSeedLengkap extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                "nama" => "Serabi Khas Notosuman H. Oemar",
                "kategori" => "serabi",
                "rating" => 4.6,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Gatot Subroto No.215",
                "waktu_buka" => "07:00",
                "waktu_tutup" => "18:00",
                "maps_link" => "https://www.google.com/maps/place/Serabi+Khas+Notosuman+H.+Oemar/data=!4m7!3m6!1s0x2e7a16654cab2383:0x7fae1d82e336b538!8m2!3d-7.5776659!4d110.8195524!16s%2Fg%2F11c54805rz!19sChIJgyOrTGUWei4ROLU244Idrn8?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4npV-M71zb7VvrUfK4ydnxDE5JjUSxXJUHJrAJvVHZnz4bWa4KFMTRwGY5KmlcP3x61Zuk5tU3J_-31vHiYyFz6bzh4YWkjCcxMF37xzoKyc5v5iS-d0ZVuhvwqgMd08TcLzA5s6=w408-h306-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Serabi Notosuman Ny. Lidia",
                "kategori" => "serabi",
                "rating" => 4.6,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Moh. Yamin No.28",
                "waktu_buka" => "05:00",
                "waktu_tutup" => "17:00",
                "maps_link" => "https://www.google.com/maps/place/Serabi+Notosuman+Ny.+Lidia/data=!4m7!3m6!1s0x2e7a16654f327ae9:0x3a3c6e3aed9ec44d!8m2!3d-7.5774521!4d110.8201082!16s%2Fg%2F1v6gb7fz!19sChIJ6XoyT2UWei4RTcSe7TpuPDo?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4npOGDvUgfIz9tIqmGWnKmZqUTwZPVxvf07N-awwogrDP0uB9-436H5ynjStRh3EFn67uJ7aRNUUSHHIWxQhSg-XGm4NEaGjiZ-PN368_aIqbUXcVjBTshOj5rwMCR_DKpGHUKXZ=w426-h240-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/serabi-notosuman-ny-lidia-muh-yamin-e618e76c-8669-4687-8377-cc567ee08e24?as=gmaps"
            ],
            [
                "nama" => "Srabi Notosuman Ny. Handayani",
                "kategori" => "serabi",
                "rating" => 4.6,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Moh. Yamin No.51",
                "waktu_buka" => "04:30",
                "waktu_tutup" => "17:00",
                "maps_link" => "https://www.google.com/maps/place/Srabi+Notosuman+Ny.+Handayani/data=!4m7!3m6!1s0x2e7a16654c0b349f:0x3bd4c5f2b545ef02!8m2!3d-7.5775686!4d110.8197841!16s%2Fg%2F1pzplgq2j!19sChIJnzQLTGUWei4RAu9FtfLF1Ds?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4npWhK40tG_xvYRyqUu_avNr-UouuFMxlsB6M9-1SLlYXoCrJUovX5iaiwh7ix8EGxSG9dewgdgV6AHl4LsCNkWnk0sRKkiDacqpy8_ECooHmrMMaj-8yaaMbavZg0vyZn_dDlyseg=w408-h306-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/serabi-notosuman-ny-handayani-c19dbdba-50c5-46ef-8998-ba87e8e85c7c?as=gmaps"
            ],
            [
                "nama" => "Serabi Kembar",
                "kategori" => "serabi",
                "rating" => 4.5,
                "harga_min" => 1000,
                "harga_max" => 25000,
                "lokasi" => "Jalan Dawung Tengah No.31B",
                "waktu_buka" => "07:00",
                "waktu_tutup" => "01:00",
                "maps_link" => "https://www.google.com/maps/place/Serabi+Kembar/data=!4m7!3m6!1s0x2e7a1673ab767ed7:0x3ff85aa21abd77b1!8m2!3d-7.586057!4d110.816373!16s%2Fg%2F11b6v9yws4!19sChIJ1352q3MWei4RsXe9GqJa-D8?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nr7K9VwMb7bAgMi1IeHBwdpEfMAYr_Uz9Oc-eeFISP7HsQM6C0Che9uY-7jcwCnSZeOE2gcWVW9pGbyUmbVaWvPDJ3BxxtGKczYkUafZPZ_j3UcasGUSHWUzuhDtwwUibbrRd4x=w408-h306-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/srabi-kembar-2-serengan-21151d98-3447-45ff-9b89-caee5ba82abb?as=gmaps"
            ],
            [
                "nama" => "Serabi Notosuman Ny Lidia Widuran",
                "kategori" => "serabi",
                "rating" => 4.8,
                "harga_min" => 1000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Sutan Syahrir No.106",
                "waktu_buka" => "05:00",
                "waktu_tutup" => "12:00",
                "maps_link" => "https://www.google.com/maps/place/Serabi+Notosuman+Ny+Lidia+Widuran/data=!4m7!3m6!1s0x2e7a17f4ecb56fad:0xa31ff0091cc4de4e!8m2!3d-7.5647202!4d110.8288765!16s%2Fg%2F11q83x3cxm!19sChIJrW-17PQXei4RTt7EHAnwH6M?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nrfpHKKjyoFeCqmDTLJmkOVF8Y1Z16Xodea9BXlojVN4x-KdwB5o_Yw2MJXoTqr5zOtCwJNi-Jueyo4pMAogYjIQwWKQS_RCGXKM6HqbvDu3XPCOdvZJE4uKzwjlYwHrxeFvL87=w408-h544-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Serabi Notodewe Mojosongo",
                "kategori" => "serabi",
                "rating" => 4.0,
                "harga_min" => 1000,
                "harga_max" => 25000,
                "lokasi" => "FR7R+5CF, Jl. Jaya Wijaya",
                "waktu_buka" => "07:00",
                "waktu_tutup" => "03:00",
                "maps_link" => "https://www.google.com/maps/place/Serabi+Notodewe+Mojosongo/data=!4m7!3m6!1s0x2e7a177b1e79cba5:0xb2d46733dc689398!8m2!3d-7.5370727!4d110.8410314!16s%2Fg%2F11gntvhqql!19sChIJpct5HnsXei4RmJNo3DNn1LI?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nqBXWKfIgCuJ8lhT82az2KtQHfD_mMII3Hk2rCd7K_UieCuQZxzT0SlN1q1SUltL8nXCYAjUKM3neMH5dgABmT1_WR9IEAlEu16G8p3jqx1OobTEbFiZ5sK2x-y8g4dFzhFIMw8AA=w408-h306-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Serabi Solo Nototuman",
                "kategori" => "serabi",
                "rating" => 4.5,
                "harga_min" => 1000,
                "harga_max" => 25000,
                "lokasi" => "Jl. Slamet Riyadi Jl. Keden No.221",
                "waktu_buka" => "09:00",
                "waktu_tutup" => "23:00",
                "maps_link" => "https://www.google.com/maps/place/Serabi+Solo+Nototuman/data=!4m7!3m6!1s0x2e7a1577a5d34fef:0x884bb37fac780e53!8m2!3d-7.5607309!4d110.7537525!16s%2Fg%2F11rvjm7h62!19sChIJ70_TpXcVei4RUw54rH-zS4g?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/p/AF1QipMEU5x7f39pqEdTc_zQ21tKpcB0_Ivx6jsvIMCO=w408-h544-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/serabi-solo-nototuman-kartosuro-gembongan-7fb1b798-2081-48d6-b288-3099707c0b84?as=gmaps"
            ],
            [
                "nama" => "Srabi Notosuman Pajang",
                "kategori" => "serabi",
                "rating" => 4.7,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Joko Tingkir No.21",
                "waktu_buka" => "07:30",
                "waktu_tutup" => "16:00",
                "maps_link" => "https://www.google.com/maps/place/Srabi+Notosuman+Pajang/data=!4m7!3m6!1s0x2e7a15914288f8df:0xd5640b41831b9ebe!8m2!3d-7.571926!4d110.7840407!16s%2Fg%2F11kgyyzl6l!19sChIJ3_iIQpEVei4Rvp4bg0ELZNU?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nqWWOd6ZhnOC3-Fdbag4lZvPScne8sfJ8qIymzDcTMZ4glvx22TE3Bl2uBl5Erkgoeu3-CKF1sZMQp9DQ0N_s6KX_07d-smYJz_RDAB8aWgm4XNe0opLr28xTUYMW8gyMVUlnI=w408-h544-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/srabi-notosuman-pajang-laweyan-225f56b7-3b55-4cff-8d87-41cd90d7cba1?as=gmaps"
            ],
            [
                "nama" => "Serabi Naknan",
                "kategori" => "serabi",
                "rating" => 5.0,
                "harga_min" => 1000,
                "harga_max" => 25000,
                "lokasi" => "Pertokoan nusukan, Jl. Adi Sumarmo No.103",
                "waktu_buka" => "07:00",
                "waktu_tutup" => "20:00",
                "maps_link" => "https://www.google.com/maps/place/Serabi+Naknan/data=!4m7!3m6!1s0x2e7a79bbf530f3e1:0xaf81b6c6eae105c6!8m2!3d-7.5448769!4d110.8148782!16s%2Fg%2F11t05xr7mf!19sChIJ4fMw9bt5ei4RxgXh6sa2ga8?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/p/AF1QipMEbjYQWH81OrY5QeA5XLhEjPDLmOWTZ7PHogxa=w408-h306-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "SERABI VETERAN 2",
                "kategori" => "serabi",
                "rating" => 4.9,
                "harga_min" => 1000,
                "harga_max" => 25000,
                "lokasi" => "Jl. Veteran, Kratonan",
                "waktu_buka" => "03:00",
                "waktu_tutup" => "09:00",
                "maps_link" => "https://www.google.com/maps/place/SERABI+SOLO+VETERAN+2/@-7.5805052,110.8155095,17z/data=!3m1!4b1!4m6!3m5!1s0x2e7a17002ad3ff47:0x9ab0553414cd7ca0!8m2!3d-7.5805052!4d110.8155095!16s%2Fg%2F11t748nfqj?authuser=0&hl=id&entry=ttu&g_ep=EgoyMDI1MDcyMC4wIKXMDSoASAFQAw%3D%3D",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nrOxyAQzDP670fGDk3SZ8OIfuxBaLJ-lRcNoP7N6j1X5NX6J8eDfmgRC-WrTy256xA2mao7z3ugmKxepYwWaDVhkSx20RmE6U-wVmdKgVHQ9uEiLedplyPm5zU_skz7gewwzvICFg=w408-h306-k-no",
                "link_pesan" => ""
            ]
        ];
        Kuliner::insert($data);
    }
}
