<?php

namespace Database\Seeders;

use App\Models\Kuliner;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TimloSeedLengkap extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                "nama" => "RM Timlo Solo",
                "kategori" => "timlo",
                "rating" => 4.3,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Jend. Urip Sumoharjo No.94",
                "waktu_buka" => "08:00",
                "waktu_tutup" => "20:00",
                "maps_link" => "https://www.google.com/maps/place/RM+Timlo+Solo/data=!4m7!3m6!1s0x2e7a16f4550f0087:0xd12da070eaa83dcb!8m2!3d-7.5645116!4d110.834624!16s%2Fg%2F1pzyjh_n9!19sChIJhwAPVfQWei4Ryz2o6nCgLdE?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh5.googleusercontent.com/p/AF1QipOOxcISR1Se1l9eetgOey54xdQQnxWwZtrDLfgh=w122-h92-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/rumah-makan-timlo-solo-128d5dd3-b3b4-4e86-9739-df0d4db1967e?as=gmaps"
            ],
            [
                "nama" => "Timlo Sastro 1",
                "kategori" => "timlo",
                "rating" => 4.5,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Abdul Muis No.32A",
                "waktu_buka" => "06:00",
                "waktu_tutup" => "15:00",
                "maps_link" => "https://www.google.com/maps/place/Timlo+Sastro+1/data=!4m7!3m6!1s0x2e7a179d7f28b811:0xa53f9091e8e6c748!8m2!3d-7.563386!4d110.8288317!16s%2Fg%2F11fn1h5_gn!19sChIJEbgof50Xei4RSMfm6JGQP6U?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh5.googleusercontent.com/p/AF1QipPyhaMQIQnndutSmW_pnk4dbfIjra7T10ZV3OMn=w189-h92-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/timlo-sastro-1-jebres-a1ef6984-1b88-4abc-8e3f-b84a2df53be7?as=gmaps"
            ],
            [
                "nama" => "Timlo Sastro 2",
                "kategori" => "timlo",
                "rating" => 4.3,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Dr. Wahidin No.30",
                "waktu_buka" => "07:00",
                "waktu_tutup" => "21:00",
                "maps_link" => "https://www.google.com/maps/place/Timlo+Sastro+2/data=!4m7!3m6!1s0x2e7a1680a5555555:0x3bb47282fc6802fa!8m2!3d-7.5689601!4d110.80515!16s%2Fg%2F1pzxqcy11!19sChIJVVVVpYAWei4R-gJo_IJytDs?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh5.googleusercontent.com/p/AF1QipN96iRwtLBE93J8o2hefxwz7Lrw1W7QadF0LiyH=w189-h92-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/timlo-sastro-2-laweyan-30bfa686-c039-44ab-a8be-60ca855a6fb2?as=gmaps"
            ],
            [
                "nama" => "Timlo Khas Solo",
                "kategori" => "timlo",
                "rating" => 4.3,
                "harga_min" => 1000,
                "harga_max" => 25000,
                "lokasi" => "Solo Grand Mall, Jl. Slamet Riyadi No.271",
                "waktu_buka" => "09:00",
                "waktu_tutup" => "21:00",
                "maps_link" => "https://www.google.com/maps/place/Timlo+Khas+Solo/data=!4m7!3m6!1s0x2e7a142a7eafc1f3:0x8bed3bd131e8aa66!8m2!3d-7.5666801!4d110.8074466!16s%2Fg%2F1pzt97xbc!19sChIJ88GvfioUei4RZqroMdE77Ys?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nrqvmEQfdGzxjwLRYDxXUGYzZfalODsvrH4na3SqZgGYojZIMBJ0QrGgxEkXL2dwgLGMyMHrh7zH0x0tiSXo9nMuO1rHToKvvC3mvj1ldAgECseJFAguVQChp1EKpqEoYkFm5hw=w408-h544-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Timlo Maestro",
                "kategori" => "timlo",
                "rating" => 4.5,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. K.H Ahmad Dahlan No.60",
                "waktu_buka" => "18:00",
                "waktu_tutup" => "00:00",
                "maps_link" => "https://www.google.com/maps/place/Timlo+Maestro/data=!4m7!3m6!1s0x2e7a166223000071:0xa0bab9f11bb6dd8e!8m2!3d-7.5693146!4d110.8250063!16s%2Fg%2F11dx8j1qbc!19sChIJcQAAI2IWei4Rjt22G_G5uqA?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh5.googleusercontent.com/p/AF1QipNFQUwVQbGEuGKhwZsx_wC8J8M7PoW-hqMKsC5H=w122-h92-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Timlo Kratonan",
                "kategori" => "timlo",
                "rating" => 4.6,
                "harga_min" => 1000,
                "harga_max" => 25000,
                "lokasi" => "Jl. Yos Sudarso No.229",
                "waktu_buka" => "08:00",
                "waktu_tutup" => "22:00",
                "maps_link" => "https://www.google.com/maps/place/Timlo+Kratonan/data=!4m7!3m6!1s0x2e7a166fb7665657:0x20476441263e950b!8m2!3d-7.5803088!4d110.821139!16s%2Fg%2F11b6v431c1!19sChIJV1Zmt28Wei4RC5U-JkFkRyA?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh5.googleusercontent.com/p/AF1QipNieWdnlEkSnB6aTbzCueK5GJYB3O332bd28vNs=w80-h107-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/timlo-kratonan-pasar-kliwon-37bd48a7-aff9-454e-8b24-cef88cca074b?as=gmaps"
            ],
            [
                "nama" => "Timlo Mbak Tiek",
                "kategori" => "timlo",
                "rating" => 4.6,
                "harga_min" => 1000,
                "harga_max" => 25000,
                "lokasi" => "Jl. Bhayangkara No.43",
                "waktu_buka" => "17:30",
                "waktu_tutup" => "23:00",
                "maps_link" => "https://www.google.com/maps/place/Timlo+Mbak+Tiek/data=!4m7!3m6!1s0x2e7a17ac47add799:0x9219b3228a6c5231!8m2!3d-7.5769162!4d110.8094362!16s%2Fg%2F11ft0458fp!19sChIJmdetR6wXei4RMVJsiiKzGZI?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh5.googleusercontent.com/p/AF1QipPlrX4VjkL5HgM0GaDTAl5LosGRrLyDhW9Snn21=w92-h92-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Timlo Maestro honggowongso",
                "kategori" => "timlo",
                "rating" => 4.6,
                "harga_min" => 1000,
                "harga_max" => 25000,
                "lokasi" => "Jl. Honggowongso No.1e",
                "waktu_buka" => "08:00",
                "waktu_tutup" => "21:00",
                "maps_link" => "https://www.google.com/maps/place/Timlo+Maestro+honggowongso/data=!4m7!3m6!1s0x2e7a176f0038c1c1:0xd2224b3a8fd925dd!8m2!3d-7.5799539!4d110.8148435!16s%2Fg%2F11stb_w_28!19sChIJwcE4AG8Xei4R3SXZjzpLItI?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nrcMsNnEt3OdL_1NIZJ0K52sidRfbusyynPGpdjeyk73YKYqA8gQX5m0a7UdsT1H09LE9dV5_LCxGN3Tfb6n3Fap1OF3SrXsI3eLfuCdid0thXNZNjPUCBPQcm3b7PeUkaI-5oZmw=w408-h544-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Timlo Pak Harto Battoo",
                "kategori" => "timlo",
                "rating" => 4.5,
                "harga_min" => 1000,
                "harga_max" => 25000,
                "lokasi" => "Jl. Abdul Muis No.118",
                "waktu_buka" => "06:30",
                "waktu_tutup" => "19:00",
                "maps_link" => "https://www.google.com/maps/place/Timlo+Pak+Harto+Battoo/data=!4m7!3m6!1s0x2e7a168d1eb6b33d:0xe0c658d68b5859ee!8m2!3d-7.5601145!4d110.8297797!16s%2Fg%2F11c5zy0lbt!19sChIJPbO2Ho0Wei4R7llYi9ZYxuA?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh5.googleusercontent.com/p/AF1QipNO2sLS8XUhh1DSh5BJk5EpPyqEYHFslY9fY8bq=w163-h92-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/timlo-battoo-pak-harto--6e0f3137-8eb5-45ce-8bfa-705b6af71f84?as=gmaps"
            ],
            [
                "nama" => "TIMLO ASLI SOLO",
                "kategori" => "timlo",
                "rating" => 4.4,
                "harga_min" => 1000,
                "harga_max" => 50000,
                "lokasi" => "Jl. Yosodipuro No.73",
                "waktu_buka" => "18:00",
                "waktu_tutup" => "23:00",
                "maps_link" => "https://www.google.com/maps/place/TIMLO+ASLI+SOLO/data=!4m7!3m6!1s0x2e7a16863b6b2b0f:0x3730fb89bc5027c2!8m2!3d-7.5648692!4d110.8188193!16s%2Fg%2F11dx9xfhv4!19sChIJDytrO4YWei4RwidQvIn7MDc?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/p/AF1QipOjEOYbwZ7CA39jiRh9ADK-U-LZDTBhnrIZkR6T=w426-h240-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/timlo-asli-solo-banjarsari-beed1997-7a4d-44f3-81cc-fc6ea1b5dfbc?as=gmaps"
            ],
            [
                "nama" => "Timlo Kwali Ayam Kampung Jempol",
                "kategori" => "timlo",
                "rating" => 4.2,
                "harga_min" => 25000,
                "harga_max" => 50000,
                "lokasi" => "Jl. R. M. Said No.9",
                "waktu_buka" => "18:00",
                "waktu_tutup" => "23:00",
                "maps_link" => "https://www.google.com/maps/place/Timlo+Kwali+Ayam+Kampung+Jempol/data=!4m7!3m6!1s0x2e7a16890b0033e9:0x2e482c0f309c2fac!8m2!3d-7.5653035!4d110.8237322!16s%2Fg%2F11c58s5bqf!19sChIJ6TMAC4kWei4RrC-cMA8sSC4?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh5.googleusercontent.com/p/AF1QipPDKsyNNgETFFzvLSrMVDZhLDsaFtGvlkhBkg9S=w92-h92-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Timlo Mas Karyo",
                "kategori" => "timlo",
                "rating" => 4.8,
                "harga_min" => 1000,
                "harga_max" => 25000,
                "lokasi" => "CQGP+4V4, Jl. Parang Kusumo",
                "waktu_buka" => "06:00",
                "waktu_tutup" => "14:00",
                "maps_link" => "https://www.google.com/maps/place/Timlo+Mas+Karyo/data=!4m7!3m6!1s0x2e7a153f744870e7:0x53516db70753a6c3!8m2!3d-7.574742!4d110.7872138!16s%2Fg%2F11l6x4w_d3!19sChIJ53BIdD8Vei4Rw6ZTB7dtUVM?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh5.googleusercontent.com/p/AF1QipPpbP8oXHXhcq1PioZp_DrcNCnSSvvaGkObpJYi=w80-h177-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Timlo Reco",
                "kategori" => "timlo",
                "rating" => 4.3,
                "harga_min" => 1000,
                "harga_max" => 25000,
                "lokasi" => "Jl. Slamet Riyadi",
                "waktu_buka" => "06:00",
                "waktu_tutup" => "15:00",
                "maps_link" => "https://www.google.com/maps/place/Timlo+Reco/data=!4m7!3m6!1s0x2e7a1505f902df0b:0x5da0237284464c5e!8m2!3d-7.5656889!4d110.769011!16s%2Fg%2F11k8ck3js6!19sChIJC98C-QUVei4RXkxGhHIjoF0?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh5.googleusercontent.com/p/AF1QipNCbpyIgeEgspeIWOk1L4Z6MrhZZQv-ewKxLPcQ=w80-h142-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Sop Ayam Kampung & Timlo Bu Evi",
                "kategori" => "timlo",
                "rating" => 4.6,
                "harga_min" => 1000,
                "harga_max" => 25000,
                "lokasi" => "Jl. Sutan Syahrir No.91",
                "waktu_buka" => "06:00",
                "waktu_tutup" => "14:00",
                "maps_link" => "https://www.google.com/maps/place/Sop+Ayam+Kampung+%26+Timlo+Bu+Evi/data=!4m7!3m6!1s0x2e7a168ba59b5d31:0xdd5c18234dd54800!8m2!3d-7.5650341!4d110.8289586!16s%2Fg%2F11c2lsc99w!19sChIJMV2bpYsWei4RAEjVTSMYXN0?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh5.googleusercontent.com/p/AF1QipOuxllqqrcWJykFvzmFgQwKhkQpD2XrhVAWuUt4=w162-h92-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/sop-ayam-kampung-timlo-bu-evi-b951e7bb-9eda-46e8-bc82-71ef9b84de4c?as=gmaps"
            ],
            [
                "nama" => "Sop Ayam Dan Timlo \"Arida\"",
                "kategori" => "timlo",
                "rating" => 4.5,
                "harga_min" => 1000,
                "harga_max" => 25000,
                "lokasi" => "Jl. Gatot Subroto No.241",
                "waktu_buka" => "06:30",
                "waktu_tutup" => "18:00",
                "maps_link" => "https://www.google.com/maps/place/Sop+Ayam+Dan+Timlo+%22Arida%22/data=!4m7!3m6!1s0x2e7a16701ad136d1:0xd13930efb190b4af!8m2!3d-7.5786749!4d110.8191176!16s%2Fg%2F11c58s92n9!19sChIJ0TbRGnAWei4Rr7SQse8wOdE?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh5.googleusercontent.com/p/AF1QipPjmdsQcfiTswKiU9M5i1UIHID_elNI1zyXtfd9=w92-h92-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/sop-ayam-dan-timlo-arida-bbff8eaf-8195-49ee-8b76-5b37ad859484?as=gmaps"
            ],
            [
                "nama" => "Selat Vien's Pusat",
                "kategori" => "timlo",
                "rating" => 4.5,
                "harga_min" => 1000,
                "harga_max" => 25000,
                "lokasi" => "Jl. Hasanudin No.99 D/E",
                "waktu_buka" => "07:30",
                "waktu_tutup" => "17:00",
                "maps_link" => "https://www.google.com/maps/place/Selat+Vien%27s+Pusat/data=!4m7!3m6!1s0x2e7a169ad305a11d:0xb231f973b3333c08!8m2!3d-7.5579556!4d110.8172852!16s%2Fg%2F1hm36dpkf!19sChIJHaEF05oWei4RCDwzs3P5MbI?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh5.googleusercontent.com/p/AF1QipNarHgxrPoWjT4n9hLkarixsCcQFoMbEs-Ht8uJ=w163-h92-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/viens-selat-segar-dan-sup-matahari-hasanuddin-898bc8d8-0301-49e5-b3c2-16c58cba4d0f?as=gmaps"
            ],
            [
                "nama" => "Warung Timlo & Gado - Gado \" Mbak Yanti \"",
                "kategori" => "timlo",
                "rating" => 4.7,
                "harga_min" => 1000,
                "harga_max" => 25000,
                "lokasi" => "FR2J+3P9, Jl. Mr. Sartono",
                "waktu_buka" => "07:00",
                "waktu_tutup" => "18:00",
                "maps_link" => "https://www.google.com/maps/place/Warung+Timlo+%26+Gado+-+Gado+%22+Mbak+Yanti+%22/data=!4m7!3m6!1s0x2e7a16eb298f5d1b:0x93d3d4eb9135f8f5!8m2!3d-7.549832!4d110.8318572!16s%2Fg%2F11b6yrfvm0!19sChIJG12PKesWei4R9fg1kevU05M?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4noaW88ywiuRqW5tOZ66FpsTyoj5cFQQ1AWtGNmW8Mdie9oI0wiofXZ59QKLmPk0qNRfJLQdwhxwE_8MbeuJ5Qb4yoFeCLFIxB-ZDXqhHM99qZRrOG7_CrWHz4xUWvAZSreL3ICKMg=w408-h306-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Timlo Solo Bang Roy",
                "kategori" => "timlo",
                "rating" => 4.6,
                "harga_min" => 1000,
                "harga_max" => 25000,
                "lokasi" => "Jl. HOS Cokroaminoto No.15",
                "waktu_buka" => "05:30",
                "waktu_tutup" => "13:30",
                "maps_link" => "https://www.google.com/maps/place/Timlo+Solo+Bang+Roy/data=!4m7!3m6!1s0x2e7a1746e72609e1:0x92f89757762267ed!8m2!3d-7.5689298!4d110.8466954!16s%2Fg%2F11p60p8b3_!19sChIJ4Qkm50YXei4R7WcidleX-JI?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh5.googleusercontent.com/p/AF1QipNwWHNEEubYHq4iENAvcOD_Vhrtsqep75APGsNW=w163-h92-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Timlo Manahan Hj. Sri",
                "kategori" => "timlo",
                "rating" => 4.7,
                "harga_min" => 1000,
                "harga_max" => 25000,
                "lokasi" => "ruko manahan, Jl. Adi Sucipto depan tk pembina blok D",
                "waktu_buka" => "15:00",
                "waktu_tutup" => "22:00",
                "maps_link" => "https://www.google.com/maps/place/Timlo+Manahan+Hj.+Sri/data=!4m7!3m6!1s0x2e7a156d1a109851:0x2ed65aff09fe82bd!8m2!3d-7.5542498!4d110.800559!16s%2Fg%2F11vclpy26t!19sChIJUZgQGm0Vei4RvYL-Cf9a1i4?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh5.googleusercontent.com/p/AF1QipMHdP-th6KS9hSL6jxZPsdQN8NZPDAf5gd-eEXK=w122-h92-k-no",
                "link_pesan" => "https://gofood.co.id/solo/restaurant/timlo-manahan-hj-sri-manahan-dc5c6693-4d02-4d9c-aeea-b672f91d828d?as=gmaps"
            ],
            [
                "nama" => "Warung Timlo Bu Nur",
                "kategori" => "timlo",
                "rating" => 4.6,
                "harga_min" => 1000,
                "harga_max" => 25000,
                "lokasi" => "CQQJ+PC4, Unnamed Road",
                "waktu_buka" => "05:00",
                "waktu_tutup" => "12:00",
                "maps_link" => "https://www.google.com/maps/place/Warung+Timlo+Bu+Nur/data=!4m7!3m6!1s0x2e7a14486373b73b:0xc6c01ae59e68ea2!8m2!3d-7.5607471!4d110.7810665!16s%2Fg%2F11f_kmf6p4!19sChIJO7dzY0gUei4Roo7mWa4BbAw?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4nreoJwNkLxWDG9o5PcnAYIGOc1ThJCGWrFS3sdTr0jeQcUMfhlAPZpXsq6jQcMUuMp3vc82ijOz9kNMpEuiFsnH4lJytsfbQK3q8IYbG2k5r_HoYfnOfCjGRBMDgI4NvlE3vLBF=w408-h544-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Timlo Bu Suratinah",
                "kategori" => "timlo",
                "rating" => 4.8,
                "harga_min" => 1000,
                "harga_max" => 25000,
                "lokasi" => "Jl. Kusumoyudan, CRPG+8CQ",
                "waktu_buka" => "16:00",
                "waktu_tutup" => "22:00",
                "maps_link" => "https://www.google.com/maps/place/Timlo+Bu+Suratinah/data=!4m7!3m6!1s0x2e7a168be71a0697:0xceb20a9f2d5dd2c0!8m2!3d-7.5641617!4d110.826118!16s%2Fg%2F11fy2tyx17!19sChIJlwYa54sWei4RwNJdLZ8Kss4?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh3.googleusercontent.com/gps-cs-s/AC9h4npUoMFDV9MCcupi2Ml9qL6DNXLXaLimfpBIfa8gXpl4cSjo0OjFSM-o6V6VCfZrf0nAkfWsCkPHkeEst91oxCQ_GA-zjNoUku0Q6QIGnH7AQokslbB19g_4pkaNOkUfRf7txyQCOg=w408-h306-k-no",
                "link_pesan" => ""
            ],
            [
                "nama" => "Timlo kangen roso",
                "kategori" => "timlo",
                "rating" => 4.5,
                "harga_min" => 1000,
                "harga_max" => 25000,
                "lokasi" => "Jl. Dr. Rajiman No.283",
                "waktu_buka" => "06:30",
                "waktu_tutup" => "12:30",
                "maps_link" => "https://www.google.com/maps/place/Timlo+kangen+roso/data=!4m7!3m6!1s0x2e7a1759dcaffca3:0x17878a701c1ef51a!8m2!3d-7.5725631!4d110.8152106!16s%2Fg%2F11ss743bwl!19sChIJo_yv3FkXei4RGvUeHHCKhxc?authuser=0&hl=id&rclk=1",
                "link_foto" => "https://lh5.googleusercontent.com/p/AF1QipMMC9z475I4geBQYcn4T7tkAko12WsyC5Kh5zj-=w80-h142-k-no",
                "link_pesan" => ""
            ],
        ];
        Kuliner::insert($data);
    }
}
