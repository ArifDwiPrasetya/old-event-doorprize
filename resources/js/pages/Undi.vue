<script setup></script>
<template>
    <div class="box-content">
        <!-- <span id="title">Pengundian Hadiah Event</span>
        <p id="event-title">Gemilang Hari Tua</p> -->

        <div class="table-container">
            <div class="row table-header grid-table">
                <div class="col-3">Hadiah</div>
                <div class="col-2">Jumlah</div>
                <div class="col-2">Aksi</div>
                <div class="col-5">Pemenang</div>
            </div>
            <div class="row table-row grid-table">
                <div class="col-3">
                    <span id="prize-name">Abu Gosok</span>
                    <img src="../assets/picture.jpg" alt="Gambar Hadiah" />
                </div>
                <div class="col-2 quantity">4</div>
                <div class="col-2 btn-wrap">
                    <button class="button btn-undi">Undi</button>
                    <button class="button btn-stop">Stop</button>
                    <button class="button btn-simpan">Simpan</button>
                </div>
                <div class="col-5 winner">
                    <div class="row row-winner">
                        <div class="col">Johny</div>
                        <div class="col">xxxxxxxxxx</div>
                    </div>
                    <div class="row row-winner">
                        <div class="col">Rony</div>
                        <div class="col">xxxxxxxxxx</div>
                    </div>
                    <div class="row row-winner">
                        <div class="col">Tugimin</div>
                        <div class="col">xxxxxxxxxx</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
img {
    width: 80%;
    object-fit: cover;
    border-radius: 0.75rem;
    border: 1px solid #cbc8c8;
    margin-top: 1em;
}

#title {
    font-size: 2em;
    font-weight: bolder;
}
#event-title {
    font-size: 1.8em;
    font-weight: bolder;
}

/* STYLE TABLE PESERTA */

.table-container {
    width: 90%;
    margin: 1.5em auto;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    font-family: "Segoe UI", sans-serif;
}

.grid-table {
    padding: 0.75em 1em;
    align-items: center;
}

.table-header {
    background-color: rgb(0, 110, 92);
    color: white;
    font-weight: bold;
    text-align: center;
    font-size: 0.95em;
    border-bottom: 2px solid rgb(0, 110, 102);
}

.table-row div {
    text-align: center;
    color: #333;
}

#prize-name {
    font-size: 1em;
    font-weight: bolder;
}
.quantity {
    font-size: 5em;
    font-weight: 2em;
}

.btn-wrap {
    height: 100%;
    display: flex;
    flex-direction: column;
    padding: 0 1em;
}

/* Style dasar untuk tombol */
.button {
    padding: 0.5em;
    border: none;
    border-radius: 8px;
    color: white;
    cursor: pointer;
    font-size: 1em;
    font-weight: bold;
    letter-spacing: 1px;
    margin-bottom: 1em;
    transition: background 0.3s ease, transform 0.2s ease;
}

.btn-undi {
    background-color: #e68139;
}

.btn-undi:hover {
    background-color: #ce6113;
}

.btn-undi:active {
    background-color: #ad4c06;
    transform: scale(0.95);
}

/* Tombol merah*/
.btn-stop {
    background-color: #e63946;
}

.btn-stop:hover {
    background-color: #d62839;
}

.btn-stop:active {
    background-color: #b71c32;
    transform: scale(0.95);
}

/* Tombol hijau*/
.btn-simpan {
    background-color: #2a9d8f;
}

.btn-simpan:hover {
    background-color: #21867a;
}

.btn-simpan:active {
    background-color: #1b6b62;
    transform: scale(0.95);
}

/* ========================= WINNER */

.winner {
    align-self: flex-start;
    background-color: whitesmoke;
}
.row-winner div {
    background-color: #fff;
    margin: 1%;
}
</style>
