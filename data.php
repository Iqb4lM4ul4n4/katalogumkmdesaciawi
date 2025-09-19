<?php 
// data.php: data dummy & helper umum

$categories = [
  ["slug" => "makanan", "name" => "Makanan"],
  ["slug" => "minuman", "name" => "Minuman"],
  ["slug" => "kerajinan", "name" => "Kerajinan"],
  ["slug" => "fesyen", "name" => "Fashion"],
  ["slug" => "agribisnis", "name" => "Agribisnis"],
];

$products = [
  [
  "id" => 1,
  "name" => "Es Teh",
  "price" => 5000,
  "category" => "minuman",
  "seller" => "UMKM Ibu Ooy Rohayani",
  "phone" => "628164872409",
  "deskripsi" => "Es Teh adalah minuman segar berbahan dasar teh yang disajikan dengan es batu, memberikan rasa dingin, menyegarkan, dan cocok diminum kapan saja. Minuman ini sederhana namun populer, mudah diterima oleh semua kalangan.",
  "varian" => "Es Teh Tawar – teh murni tanpa gula, lebih ringan dan alami.
<br> Es Teh Lemon – kombinasi teh dingin dengan perasan lemon, segar dan asam manis.
<br> Es Teh Susu (Teh Tarik Dingin) – teh dipadu dengan susu kental manis, creamy dan nikmat.
<br> Es Teh Melati – teh melati dengan aroma bunga yang khas dan menenangkan.
<br> Es Teh Lychee – teh segar dengan tambahan sirup atau buah leci, manis dan fruity.
<br> Es Teh Pandan – teh dengan aroma pandan, harum dan unik.",
  "bahan" => "Daun teh / teh celup, Air matang, Es batu, Gula (opsional, sesuai varian)",
  "image" => "gambar/esteh.webp"
],
[
  "id" => 2,
  "name" => "Warung Teh Apong",
  "price" => 1000,
  "category" => "makanan",
  "seller" => "UMKM Ibu Apong",
  "phone" => "6282126566179",
  "deskripsi" => "Cibay, Pisang Aroma, Basreng, CItul, dll.",
  "varian" => "Original,Pedas,Balado,Keju",
  "bahan" => "-",
   "image" => "gambar/cimol.webp"
],
[
  "id" => 3,
  "name" => "Siomay Hokkie",
  "price" => 10000,
  "category" => "makanan",
  "seller" => "UMKM Ibu Nurjanah",
  "phone" => "6283829385411",
  "deskripsi" => "Siomay Hokkie adalah jajanan khas nusantara yang terbuat dari campuran ikan segar, tepung, dan bumbu pilihan, kemudian dikukus hingga matang sempurna. Disajikan dengan tambahan kentang, kol, pare, tahu, serta disiram dengan saus kacang gurih, kecap manis, dan perasan jeruk limau yang membuat rasanya semakin nikmat. Cocok dinikmati sebagai camilan maupun hidangan utama.",
  "varian" => "Porsi kecil, Porsi besar",
  "bahan" => "Ikan tenggiri, tepung tapioka, tahu, kol, kentang, pare, telur, bumbu kacang, kecap, jeruk limau",
  "image" => "gambar/siomay.jpg"
],
[
  "id" => 4,
  "name" => "Kupat Tahu",
  "price" => 10000,
  "category" => "makanan",
  "seller" => "UMKM Bapak Mimin Suryamin",
  "phone" => "628138255363",
  "deskripsi" => "Kupat tahu adalah salah satu makanan khas Indonesia yang sederhana namun lezat. Hidangan ini terdiri dari kupat (ketupat atau lontong) yang dipotong kecil, lalu disajikan bersama tahu goreng yang renyah, disiram dengan saus kacang gurih manis pedas, dan biasanya dilengkapi dengan tauge, irisan kol, mentimun, serta taburan bawang goreng. Rasanya perpaduan antara gurih, manis, pedas, dan segar, menjadikannya makanan favorit di berbagai daerah, khususnya Jawa Barat dan Jawa Tengah.",
  "varian" => "Porsi kecil, Porsi besar",
  "bahan" => "Ikan tenggiri, tepung tapioka, tahu, kol, kentang, pare, telur, bumbu kacang, kecap, jeruk limau",
  "image" => "gambar/kupat.jpg"
],
[
  "id" => 5,
  "name" => "Gula Merah",
  "price" => 2000,
  "category" => "makanan",
  "seller" => "UMKM Bapak Edih",
  "phone" => "628522000743",
  "deskripsi" => "Gula merah adalah pemanis alami yang terbuat dari nira pohon kelapa, aren, atau tebu yang dimasak hingga mengental dan kemudian dicetak. Rasanya manis khas dengan aroma karamel yang lembut. Selain digunakan sebagai bahan dasar pembuatan kue tradisional, minuman, maupun masakan, gula merah juga kaya akan mineral alami sehingga lebih sehat dibandingkan gula pasir. Teksturnya bisa padat, setengah padat, atau cair, tergantung cara pengolahan.",
  "varian" => "-",
  "bahan" => "Asli tanpa campuran apapun",
  "image" =>"gambar/gula.jpg"],
[
  "id" => 6,
  "name" => "Permen Karamel HOPYES",
  "price" => 1000,
  "category" => "makanan",
  "seller" => "UMKM Bapak Umar",
  "phone" => "628138255363",
  "deskripsi" => "Permen Karamel Hopyes adalah camilan manis yang menghadirkan sensasi legit karamel dengan tekstur lembut di mulut. Dibuat dari bahan berkualitas seperti gula pilihan, susu, dan mentega, permen ini memberikan rasa manis yang pas, tidak berlebihan, serta aroma karamel yang khas..",
  "varian" => "-",
  "bahan" => "Gula, tepung Aren,",
  "image" => "gambar/hopyes.jpg"
],
[
  "id" => 8,
  "name" => "Risoles",
  "price" => 3000,
  "category" => "makanan",
  "seller" => "UMKM Ibu Dewi Setiawati",
  "phone" => "6285801373668",
  "deskripsi" => "Risol adalah salah satu jajanan tradisional yang berbentuk gulungan dengan kulit tipis bertekstur lembut atau renyah, tergantung cara pengolahannya. Di dalamnya diisi dengan berbagai macam bahan seperti sayuran, daging, atau campuran keju dan mayones, kemudian digoreng hingga berwarna keemasan. Rasanya gurih, renyah di luar, dan lembut di dalam, menjadikan risol cocok sebagai camilan, hidangan arisan, hingga sajian pesta.",
  "varian" => "Risol Sayur Isi utama wortel, kentang, buncis, dan kadang tauge. Cocok untuk camilan ringan dan lebih sehat.
Risol Ayam
Risol Keju
Risol Manis Cokelat/Pisang)",
  "bahan" => "Kulit Risol Terbuat dari campuran tepung terigu, telur, susu cair/air, dan sedikit garam.
Dadar tipis di atas wajan anti lengket untuk membungkus isi.
Putih telur atau adonan telur kocok.
Tepung panir atau tepung roti untuk memberikan lapisan renyah.",
  "image" => "gambar/risol.webp"
],
[
  "id" => 9,
  "name" => "Kripik Singkong ",
  "price" => 10000,
  "category" => "makanan",
  "seller" => "UMKM Bapak Tatang Hidayatullah",
  "phone" => "6285322417053",
  "deskripsi" => "Kripik singkong adalah camilan renyah yang terbuat dari irisan tipis singkong pilihan, digoreng hingga garing dan dibumbui dengan berbagai rasa. Teksturnya gurih, kriuk di setiap gigitan, dan cocok dinikmati kapan saja. Dari rasa original asin hingga pedas manis kekinian, kripik singkong selalu jadi favorit semua kalangan.",
  "varian" => "Porsi kecil, Porsi besar",
  "bahan" => "-",
  "image" => "gambar/kripik.jpg"
],
[
  "id" => 10,
  "name" => "Sistik",
  "price" => 10000,
  "category" => "makanan",
  "seller" => "UMKM Ibu Lela fitriani",
  "phone" => "6289693571700",
  "deskripsi" => "Sistik adalah camilan gurih renyah berbahan dasar sosis yang dipotong memanjang lalu digoreng hingga kering seperti stik. Teksturnya kriuk di luar, lembut di dalam, dengan rasa gurih khas sosis. Praktis, enak, dan cocok dinikmati kapan saja sebagai teman santai atau jajanan anak-anak.",
  "varian" => "original,pedas, balado, keju",
  "bahan" => "-",
  "image" => "gambar/sistik.jpg"
],
[
  "id" => 11,
  "name" => "Cireng",
  "price" => 1000,
  "category" => "makanan",
  "seller" => "UMKM Ibu Eneng Leni",
  "phone" => "6281572797388",
  "deskripsi" => "Cireng (aci digoreng) adalah jajanan khas Sunda yang terbuat dari adonan tepung tapioka berbumbu lalu digoreng hingga renyah di luar dan kenyal di dalam. Rasanya gurih, cocok disantap selagi hangat dengan berbagai cocolan sambal, saus kacang, atau bumbu pedas. Cireng populer sebagai camilan sederhana yang selalu bikin nagih.",
  "varian" => "Cireng Original – gurih polos tanpa isi, Cireng Isi Ayam – berisi tumisan ayam cincang berbumbu, Cireng Isi Sosis – potongan sosis gurih di dalam, Cireng Isi Kornet – kornet sapi pedas/gurih sebagai isian, Cireng Isi Keju – lelehan keju lumer saat digigit., Cireng Isi Pedas – berisi sambal oncom atau cabai rawit, Cireng Bumbu Rujak – disajikan dengan saus rujak manis pedas.",
  "bahan" => "Tepung tapioka (aci), Tepung terigu (opsional, untuk tambahan tekstur), Bawang putih halus, Daun bawang (iris halus), Garam & merica, Air hangat (untuk adonan), Minyak goreng (untuk menggoreng)",
  "image" => "gambar/cireng.jpg"
],
[
  "id" => 12,
  "name" => "Bacil",
  "price" => 1000,
  "category" => "makanan",
  "seller" => "UMKM Ibu Ipah Sarpiah",
  "phone" => "628138255363",
  "deskripsi" => "Bacil adalah camilan khas Sunda berbahan dasar tepung aci (tepung tapioka) yang kenyal dan gurih, dibentuk menyerupai bakso. Biasanya disajikan dengan kuah pedas gurih, ditambah topping seperti ceker, siomay, atau tahu. Rasanya kenyal, pedas, dan bikin nagih, cocok disantap saat santai bersama teman maupun keluarga.",
  "varian" => "Porsi kecil, Porsi besar",
  "bahan" => "Ikan tenggiri, tepung tapioka, tahu, kol, kentang, pare, telur, bumbu kacang, kecap, jeruk limau",
  "image" => "gambar/bacil.png"
],
[
  "id" => 13,
  "name" => "Bawang Goreng Instant Itikurih",
  "price" => 15000,
  "category" => "makanan",
  "seller" => "UMKM Bapak Endang Sirod",
  "phone" => "6282218757698",
  "deskripsi" => "Bawang Goreng Instan adalah produk olahan bawang pilihan yang diiris tipis, digoreng dengan teknik khusus hingga menghasilkan tekstur renyah dan aroma harum yang khas. Produk ini dikemas secara higienis sehingga tetap terjaga kerenyahannya dan tahan lama tanpa menggunakan bahan pengawet.",
  "varian" => "Kemasan kecil,Kemasan Sedang,Kemasan Besar",
  "bahan" => "Bawang Goreng Sumenep",
  "image" => "gambar/bawang.jpeg"
],
[
  "id" => 14,
  "name" => "Nasi Goreng",
  "price" => 15000,
  "category" => "makanan",
  "seller" => "UMKM Bapak Nana",
  "phone" => "62.............",
  "deskripsi" => "Nasi Goreng khas dengan cita rasa gurih dan rempah pilihan, disajikan dengan aneka pelengkap yang membuat setiap suapan semakin nikmat. Cocok untuk makan siang maupun malam.",
  "varian" => "Porsi kecil, Porsi besar",
  "bahan" => "Ikan tenggiri, tepung tapioka, tahu, kol, kentang, pare, telur, bumbu kacang, kecap, jeruk limau",
  "image" => "gambar/nasgor.webp"
],
[
  "id" => 15,
  "name" => "Nasi Uduk",
  "price" => 10000,
  "category" => "makanan",
  "seller" => "UMKM Ibu Ifah",
  "phone" => "628970280031",
  "deskripsi" => "Biasanya nasi uduk disajikan dengan berbagai lauk pendamping seperti ayam goreng, telur dadar, tempe orek, bihun goreng, sambal kacang, serta taburan bawang goreng renyah di atasnya. Hidangan ini sering disantap sebagai menu sarapan, acara hajatan, atau sekadar makan malam bersama keluarga. Ciri khas nasi uduk adalah perpaduan rasa gurih pada nasinya dengan beragam lauk yang menambah kenikmatan, menjadikannya hidangan sederhana namun selalu dirindukan banyak orang.",
  "varian" => "Porsi kecil, Porsi besar",
  "bahan" => "Beras, Santan kelapa, Daun salam, Daun jeruk (opsional, untuk wangi), Serai (memarkan),Lengkuas (geprek),Garam secukupnya",
  "image" => "gambar/nasiuduk.webp"
],
[
  "id" => 16,
  "name" => "Mie Ayam",
  "price" => 10000,
  "category" => "makanan",
  "seller" => "UMKM Bapak Ajidin",
  "phone" => "6289514659401",
  "deskripsi" => "Mie ayam adalah salah satu hidangan populer di Indonesia yang terdiri dari mie kuning yang lembut, disajikan dengan topping ayam berbumbu manis gurih, kuah kaldu hangat, serta berbagai pelengkap seperti sawi hijau, pangsit, bakso, atau kerupuk. Cita rasa mie ayam berasal dari racikan bumbu ayam yang ditumis dengan kecap manis, bawang, dan rempah-rempah, sehingga menghasilkan aroma khas yang menggugah selera. Biasanya mie ayam dinikmati sebagai menu makan siang atau malam, cocok disantap dalam segala suasana karena rasanya yang ringan sekaligus mengenyangkan.",
  "varian" => "Porsi kecil, Porsi besar",
  "bahan" => "mie telur, daging ayam, kecap manis, bawang putih, bawang merah, jahe, daun salam, daun jeruk, garam, gula, merica bubuk, tulang ayam, air, bawang putih goreng, daun bawang, sawi hijau, pangsit, bakso, bawang goreng, sambal, jeruk limau.",
  "image" => "gambar/mieayam.jpg"
],
[
  "id" => 17,
  "name" => "Gorengan",
  "price" => 1000,
  "category" => "makanan",
  "seller" => "UMKM Ibu Sari AUlia",
  "phone" => "6282218757698",
  "deskripsi" => "Ragam gorengan sangat beragam, mulai dari bakwan, tempe goreng, tahu isi, pisang goreng, hingga ubi goreng. Kesederhanaan bahan dan cara memasaknya membuat gorengan selalu menjadi pilihan favorit di warung, pinggir jalan, hingga acara kumpul keluarga.",
  "varian" => "Bakwan/bala-bala, Pisang Goreng, Cireng, Gehu, Gorengan Tempe, Comro,Misro, dll",
  "bahan" => "tepung terigu, tepung beras, air, garam, bawang putih, bawang merah, merica, kol, wortel, taoge, daun bawang, tempe, tahu, pisang, ubi, minyak goreng.",
  "image" => "gambar/gorengan.jpg"
],
[
  "id" => 18,
  "name" => "Bakso & Mie Ayam",
  "price" => 10000,
  "category" => "makanan",
  "seller" => "UMKM Bapak Deni Nurman",
  "phone" => "6285216848291",
  "deskripsi" => "Bakso adalah makanan populer khas Indonesia yang berbentuk bulatan daging, disajikan dalam kuah kaldu hangat bersama mie, bihun, sayuran, tahu, pangsit, dan sambal, memiliki cita rasa gurih, kenyal, dan nikmat",
  "varian" => "Porsi kecil, Porsi besar",
  "bahan" => "daging sapi giling, tepung tapioka, bawang putih, bawang merah goreng, garam, merica, es batu, air, daun bawang, seledri, mie kuning, bihun, tahu, pangsit goreng atau rebus, kecap, sambal, cuka.",
  "image" => "gambar/baso.jpg"
],[
  "id" => 19,
  "name" => "Kue Basah",
  "price" => 1000,
  "category" => "makanan",
  "seller" => "UMKM Ibu Olis Rohimah",
  "phone" => "6288218328133",
  "deskripsi" => "Kue basah adalah jajanan tradisional Indonesia yang umumnya bertekstur lembut, legit, dan manis, sering disajikan sebagai hidangan penutup atau camilan pada acara tertentu, biasanya dibuat dengan bahan sederhana dan memiliki variasi bentuk serta warna yang menarik.",
  "varian" => "Porsi kecil, Porsi besar",
  "bahan" => "tepung beras, tepung ketan, tepung terigu, santan, gula merah, gula pasir, kelapa parut, daun pandan, daun pisang, garam, pewarna alami.",
  "image" => "gambar/kuebasah.webp"
],
[
  "id" => 20,
  "name" => "Cireng & Cipak",
  "price" => 1000,
  "category" => "makanan",
  "seller" => "UMKM Bapak Endang Sirod",
  "phone" => "6282240078424",
  "deskripsi" => "Cipak (aci dipak) merupakan olahan aci khas Tasikmalaya yang berbentuk pipih, gurih, dan kenyal, biasanya dimakan dengan sambal kacang atau bumbu pedas.Cireng adalah jajanan khas Sunda berbahan dasar tepung tapioka yang digoreng hingga renyah di luar dan kenyal di dalam, biasanya disajikan dengan bumbu rujak pedas manis",
  "varian" => "Porsi kecil, Porsi besar",
  "bahan" => "tepung tapioka, bawang putih, daun bawang, garam, kaldu bubuk, air, minyak goreng.",
  "image" => "gambar/cipak.jpg"
],
[
  "id" => 21,
  "name" => "Seblak Kering",
  "price" => 1000,
  "category" => "makanan",
  "seller" => "UMKM Ibu Maya Damayanti",
  "phone" => "628532417053",
  "deskripsi" => "Seblak kering adalah camilan khas Sunda yang berbahan dasar kerupuk mentah digoreng kering kemudian diberi bumbu pedas gurih, teksturnya renyah dengan rasa khas rempah yang menggugah selera, cocok dijadikan teman santai atau camilan sehari-hari.. Disajikan dengan tambahan kentang, kol, pare, tahu, serta disiram dengan saus kacang gurih, kecap manis, dan perasan jeruk limau yang membuat rasanya semakin nikmat. Cocok dinikmati sebagai camilan maupun hidangan utama.",
  "varian" => "Porsi kecil, Porsi besar",
  "bahan" => "kerupuk mentah, bawang putih, bawang merah, cabai merah, cabai rawit, kencur, daun jeruk, gula, garam, penyedap rasa, minyak goreng",
  "image" => "gambar/sebring.webp"
],
[
  "id" => 22,
  "name" => "Usus Krispi",
  "price" => 5000,
  "category" => "makanan",
  "seller" => "UMKM Bapak Faisal Rizaldi",
  "phone" => "6285659661638",
  "deskripsi" => "Usu krispi adalah camilan gurih yang terbuat dari usus ayam yang dibersihkan, direbus, lalu dibumbui dan digoreng dengan balutan tepung hingga renyah, rasanya gurih, kriuk, dan cocok sebagai lauk maupun camilan..",
  "varian" => "Porsi kecil, Porsi besar",
  "bahan" => "usus ayam, tepung terigu, tepung tapioka, bawang putih, ketumbar, garam, merica, kaldu bubuk, air, minyak goreng.",
  "image" => "gambar/usus.webp"
],
[
  "id" => 22,
  "name" => "Itik Kurih",
  "price" => 1000,
  "category" => "makanan",
  "seller" => "UMKM Ibu Hj Leni Jamilah",
  "phone" => "6282218757698",
  "deskripsi" => "Siomay Hokkie adalah jajanan khas nusantara yang terbuat dari campuran ikan segar, tepung, dan bumbu pilihan, kemudian dikukus hingga matang sempurna. Disajikan dengan tambahan kentang, kol, pare, tahu, serta disiram dengan saus kacang gurih, kecap manis, dan perasan jeruk limau yang membuat rasanya semakin nikmat. Cocok dinikmati sebagai camilan maupun hidangan utama.",
  "varian" => "Porsi kecil, Porsi besar",
  "bahan" => "Ikan tenggiri, tepung tapioka, tahu, kol, kentang, pare, telur, bumbu kacang, kecap, jeruk limau",
  "image" => "gambar/renngianang2.jpeg"
],
[
  "id" => 23,
  "name" => "Moy Snack",
  "price" => 1000,
  "category" => "makanan",
  "seller" => "UMKM Ibu Ai Susanti",
  "phone" => "6288218328133",
  "deskripsi" => "Bolu adalah kue bertekstur lembut dan empuk dengan rasa manis, biasanya dipanggang atau dikukus, sering disajikan sebagai camilan, hidangan acara, maupun teman minum teh dan kopi, serta memiliki banyak variasi rasa dan bentuk.",
  "varian" => "Porsi kecil, Porsi besar",
  "bahan" => "tepung terigu, telur, gula pasir, margarin atau mentega, baking powder, susu, vanili, garam",
  "image" => "gambar/bolumoy.jpg"
],
[
  "id" => 24,
  "name" => "Sang Juragan",
  "price" => 5000,
  "category" => "minuman",
  "seller" => "UMKM Bapak Wildan AL Rosyid",
  "phone" => "6282240078424",
  "deskripsi" => "Es lemon adalah minuman segar dengan cita rasa asam manis yang menyegarkan, dibuat dari perasan lemon segar yang dicampur dengan gula dan es, cocok diminum saat cuaca panas untuk menghilangkan dahaga.",
  "varian" => "Porsi kecil, Porsi besar",
  "bahan" => "lemon segar, gula pasir, air, es batu, madu (opsional), daun mint (opsional).",
  "image" => "gambar/eslemon.webp"
],
[
  "id" => 25,
  "name" => "Suka Aksa",
  "price" => 1000,
  "category" => "makanan",
  "seller" => "UMKM Bapak Endang Sirod",
  "phone" => "6282240078424",
  "deskripsi" => "Basreng (bakso goreng) adalah camilan khas Sunda yang terbuat dari bakso ikan atau bakso aci yang diiris tipis lalu digoreng hingga kering dan renyah, kemudian diberi taburan bumbu pedas gurih, rasanya kriuk, pedas, dan nagih",
  "varian" => "original, pedas, keju, barbeque, jagung manis",
  "bahan" => "bakso ikan atau bakso aci, tepung tapioka, bawang putih, garam, kaldu bubuk, cabai bubuk, bumbu balado, minyak goreng.",
  "image" => "gambar/basreng.jfif"
],
[
  "id" => 26,
  "name" => "Dapur Pipir ceu Ipah",
  "price" => 1000,
  "category" => "makanan",
  "seller" => "UMKM Ibu Ipah Saripah",
  "phone" => "6282240078424",
  "deskripsi" => "Cilok goang adalah jajanan khas Tasikmalaya berbahan dasar aci (tepung tapioka) yang dibentuk bulat kenyal mirip bakso, disajikan dengan kuah pedas gurih berbumbu cabai rawit giling (goang), rasanya kenyal, pedas, dan hangat di badan.",
  "varian" => "ilok isi ayam, cilok isi keju, cilok bumbu kacang, cilok goreng)",
  "bahan" => "tepung tapioka, tepung terigu, bawang putih, daun bawang, garam, merica, kaldu bubuk, air panas, cabai rawit, bawang merah, bawang putih, kencur, gula, garam, minyak goreng.",
  "image" => "gambar/ipah.webp"
],
[
  "id" => 27,
  "name" => "Cireng Mbak Idar",
  "price" => 1000,
  "category" => "makanan",
  "seller" => "UMKM Ibu Idar Darsinah",
  "phone" => "6282240078424",
  "deskripsi" => "ireng (aci digoreng) adalah jajanan khas Sunda berbahan dasar tepung tapioka yang digoreng hingga garing di luar namun tetap kenyal di dalam, biasanya disantap dengan bumbu rujak pedas manis, cocok sebagai camilan atau teman bersantai..",
  "varian" => "cireng isi ayam, cireng isi keju, cireng isi sosis, cireng bumbu rujak",
  "bahan" => "tepung tapioka, bawang putih, daun bawang, ketumbar, garam, merica, kaldu bubuk, air panas, minyak goreng.",
  "image" => "gambar/cirengidar.jpg"
],
[
  "id" => 28,
  "name" => "Suka Aska (Lumpia Crispy)",
  "price" => 1000,
  "category" => "makanan",
  "seller" => "UMKM Ibu Idar Darsinah",
  "phone" => "6285332417043",
  "deskripsi" => "Lumpia krispi adalah camilan gurih berisi sayuran atau daging yang dibungkus kulit tipis lalu digoreng hingga garing keemasan, rasanya renyah di luar dan lembut gurih di dalam, cocok disajikan dengan cabai rawit atau saus manis pedas..",
  "varian" => "lumpia isi ayam, lumpia isi sayur, lumpia isi sosis, lumpia isi keju",
  "bahan" => "kulit lumpia, wortel, kol, tauge, bawang putih, bawang merah, daging ayam cincang atau udang (opsional), garam, merica, saus tiram, minyak goreng.",
  "image" => "gambar/lumpia.jpg"
],
[
  "id" => 29,
  "name" => "Kripca Zahran Snack",
  "price" => 1000,
  "category" => "makanan",
  "seller" => "UMKM Ibu Ani Nuraeni",
  "phone" => "6282240078424",
  "deskripsi" => "Kripca (kripik aci) adalah camilan khas Jawa Barat yang terbuat dari aci (tepung tapioka) yang dibentuk tipis kemudian digoreng hingga renyah, diberi taburan bumbu pedas gurih, rasanya kriuk, pedas, dan bikin ketagihan..",
  "varian" => "original, pedas manis, jagung manis, keju, barbeque",
  "bahan" => "tepung tapioka, bawang putih, garam, kaldu bubuk, cabai bubuk, bubuk balado, minyak goreng",
  "image" => "gambar/kripca.jfif"
],
[
  "id" => 30,
  "name" => "Bakso Deni",
  "price" => 1000,
  "category" => "makanan",
  "seller" => "UMKM Bapak Deni Nurman",
  "phone" => "6285216848291",
  "deskripsi" => "Bakso adalah makanan khas Indonesia berbentuk bulatan daging yang bertekstur kenyal dan gurih, disajikan dalam kuah kaldu panas bersama mie, bihun, sayuran, tahu, dan pelengkap lain, sering disantap dengan sambal, kecap, atau cuka sesuai selera",
  "varian" => "bakso urat, bakso telur, bakso keju, bakso aci",
  "bahan" => "daging sapi giling, tepung tapioka, bawang putih, bawang merah goreng, garam, merica, kaldu bubuk, es batu, air, daun bawang, seledri, mie kuning, bihun, tahu, sawi hijau, kecap manis, sambal, cuka.",
  "image" => "gambar/permen.jfif"
],
[
  "id" => 31,
  "name" => "Donat DO.P",
  "price" => 1000,
  "category" => "makanan",
  "seller" => "UMKM Ibu Aat Solihat",
  "phone" => "6282240078424",
  "deskripsi" => "Donat adalah kue berbentuk bulat dengan lubang di tengah atau berbentuk bulat isi, memiliki tekstur lembut dan empuk, biasanya digoreng lalu diberi taburan gula halus, cokelat, keju, atau berbagai topping menarik, cocok sebagai camilan atau hidangan penutup.",
  "varian" => "donat keju, donat green tea, donat isi selai, donat glaze",
  "bahan" => "tepung terigu, ragi instan, gula pasir, susu bubuk, telur, margarin atau mentega, garam, air hangat, minyak goreng, gula halus atau topping sesuai selera.",
  "image" => "gambar/donat.jfif"
],
[
  "id" => 32,
  "name" => "Masakan Dua Putri",
  "price" => 5000,
  "category" => "makanan",
  "seller" => "UMKM Ibu Rahmawati",
  "phone" => "6285353579838",
  "deskripsi" => "Masakan adalah hasil olahan bahan makanan yang diolah dengan cara tertentu seperti direbus, digoreng, dibakar, dikukus, atau ditumis untuk menghasilkan hidangan yang siap disantap. Masakan bisa berupa lauk, sayuran, atau hidangan utama dengan cita rasa beragam, mulai dari gurih, manis, pedas, hingga asam sesuai resep dan budaya masing-masing daerah.",
  "varian" => "rendang, soto, gudeg, sayur asem, nasi goreng dll",
  "bahan" => "beras, daging ayam, daging sapi, ikan, telur, tahu, tempe, sayuran (bayam, kangkung, wortel, kol), bawang merah, bawang putih, cabai, garam, gula, merica, minyak goreng, santan, rempah-rempah (jahe, kunyit, lengkuas, serai, daun salam)",
  "image" => "gambar/duaputri.jpg"
],



  // tambahkan produk lain dengan "phone"
];

function rupiah($angka){
  return "Rp " . number_format($angka, 0, ',', '.');
}
