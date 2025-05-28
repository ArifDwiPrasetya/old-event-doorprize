## APLIKASI PENGUNDIAN DOORPRIZE

## Teknologi

-   PHP 8.2
-   Laravel 12
-   Vue JS 3
-   Axios fetch API

## Fitur Aplikasi

USER (MASYARAKAT PENDAFTAR EVENT)
-Melakukan pendaftaran dengan memasukkan data diri di halaman utama ( " / ")
-Mendapatkan Kupon Undian

ADMIN
-Login / Logout
-Penambahan Event, Edit, dan Delete ( CRUD )
-Export PDF daftar peserta dan pemenang
-Diskualifikasi peserta
-Undi pemenang hadiah

## Desain Database (Paste code into dbdiagram.io) ⬇️⬇️⬇️

// Final DB schema for event registration and doorprize system

Table users {
id integer [primary key]
username varchar
password varchar
role varchar
created_at timestamp
updated_at timestamp
}

Table participants {
id integer [primary key]
fullname varchar
nik varchar
address varchar
phone_number varchar
created_at timestamp
}

Table events {
id integer [primary key]
title varchar
description text [note: 'Event details']
status varchar
created_at timestamp
deleted_at timestamp
updated_at timestamp
}

Table registrations {
id integer [primary key]
participant_id integer
event_id integer
coupon_code varchar
status varchar
created_at timestamp
deleted_at timestamp
}

Table prizes {
id integer [primary key]
event_id integer
prize_name varchar
quantity integer
created_at timestamp
updated_at timestamp
}

Table prize_winners {
id integer [primary key]
registration_id integer [unique]
prize_id integer
created_at timestamp
}

// Spatie Media Library table
Table media {
id bigint [primary key]
model_type varchar
model_id bigint
uuid varchar [unique]
collection_name varchar
name varchar
file_name varchar
mime_type varchar
disk varchar
conversions_disk varchar
size integer
manipulations json
custom_properties json
generated_conversions json
responsive_images json
order_column integer
created_at timestamp
updated_at timestamp

note: 'Polymorphic relation to models like events and prizes'
}

// Relationships

Ref registration_user : registrations.participant_id > participants.id
Ref registration_event : registrations.event_id > events.id
Ref prize_event : prizes.event_id > events.id
Ref: prize_winners.registration_id > registrations.id
Ref winner_prize : prize_winners.prize_id > prizes.id

// nb : Relasi One to One dari registrations ke prize_winners

## ====================================================

## DAFTAR KEKURANGAN APLIKASI

## ====================================================

1. Belum ada management user ( fitur untuk menambahkan admin baru dan mengelola administrator )
   login awal masih menggunakan seeder " username : superadmin , password : 12345 "
2. Belum bisa digunakan untuk pelaksanaan multiple event, baru bisa menjalankan satu event saja
3. Masih ada bug visual hasil dari style penetapan height : 100vh dan 120% (dapat ditemui pada modal pengundian seperti ada kotak warna putih di bawah kiri, modal preview saat input background di modal penambahan event)
4. Pada fitur edit detail event, jika hadiah terlalu banyak sehingga menghasilkan tinggi tampilan web yang melebihi 100vh maka input hadiah dapat dimanipulasi sebelum button edit ditekan (meskipun tidak ada masalah juga karena tidak dapat disimpan). Hal ini karena fitur edit dan batal memanfaatkan display dari tag div dengan warna transparan
5. Ada bug visual pada fitur edit background, saat melakukan edit background kemudian kita simpan, maka bagian preview background akan sekilas menampilkan preview gambar background yang lama sebelum menampilkan background yang baru.
6. Belum ada fitur filter untuk event maupun peserta
7. Belum ada penambahan logo event ke database, sehingga logo yang ada masih static
8. Belum ada pagination untuk list data peserta
9. Vertical navigation admin belum bisa collapse menjadi button
10. Animasi form input pada halaman pendaftaran peserta masih menggunakan hard shrink antara dua komponen tag utama, sehingga animasi saat pertamakali klik button daftar seringkali kasar.
11. Belum ada tampilan loading yang baik saat fetch data
12. Pembuatan frontend halaman website masih banyak menggunakan custom css dasar sehingga ada penggunaan margin dan px yang berpengaruh pada responsive dan kenyamanan pandangan pengguna website.
