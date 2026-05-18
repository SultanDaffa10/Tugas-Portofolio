<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

body{
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #eef2ff, #f8fafc);
}

/* CONTAINER */
.home-card{
    max-width: 1050px;
    margin: 40px auto;
    background: rgba(255,255,255,0.8);
    backdrop-filter: blur(12px);
    border-radius: 28px;
    padding: 35px;
    box-shadow: 0 10px 35px rgba(0,0,0,0.08);
    position: relative;
    overflow: hidden;
}

/* BACKGROUND EFFECT */
.home-card::before{
    content: '';
    position: absolute;
    width: 220px;
    height: 220px;
    background: #5b7cff;
    border-radius: 50%;
    top: -120px;
    right: -100px;
    opacity: 0.12;
}

.home-card::after{
    content: '';
    position: absolute;
    width: 180px;
    height: 180px;
    background: #7c4dff;
    border-radius: 50%;
    bottom: -100px;
    left: -80px;
    opacity: 0.10;
}

/* FOTO */
.profile-img{
    width: 100%;
    max-width: 260px;
    border-radius: 22px;
    object-fit: cover;
    border: 5px solid white;
    box-shadow: 0 12px 25px rgba(0,0,0,0.12);
    transition: 0.3s ease;
}

.profile-img:hover{
    transform: scale(1.02);
}

/* TITLE */
.profile-title{
    font-size: 30px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 4px;
}

.profile-subtitle{
    color: #64748b;
    font-size: 14px;
    margin-bottom: 25px;
}

/* INFO BOX */
.info-box{
    background: rgba(255,255,255,0.65);
    border-radius: 18px;
    padding: 18px 22px;
}

/* TABLE */
.profile-table{
    width: 100%;
}

.profile-table tr{
    border-bottom: 1px solid rgba(0,0,0,0.05);
}

.profile-table tr:last-child{
    border-bottom: none;
}

.profile-table td{
    padding: 12px 5px;
    font-size: 15px;
}

.profile-table td:first-child{
    width: 120px;
}

/* LABEL */
.label-badge{
    background: linear-gradient(135deg, #4f7cff, #7c4dff);
    color: white;
    padding: 6px 14px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 500;
    display: inline-block;
    box-shadow: 0 6px 15px rgba(79,124,255,0.25);
}

/* DESCRIPTION */
.profile-desc{
    margin-top: 20px;
    color: #64748b;
    line-height: 1.8;
    font-size: 14px;
}

/* RESPONSIVE */
@media(max-width:768px){

    .home-card{
        padding: 25px;
    }

    .profile-title{
        font-size: 24px;
        margin-top: 20px;
    }

    .profile-img{
        max-width: 220px;
    }

}
</style>

<div class="container">

    <div class="home-card">

        <div class="row g-4 align-items-start">

            <!-- FOTO -->
            <div class="col-md-4 text-center">
                <img src="img/In Bromo.jpg" class="profile-img">
            </div>

            <!-- CONTENT -->
            <div class="col-md-8">

                <h1 class="profile-title">
                    Hello, I'm Daffa 👋
                </h1>

                <p class="profile-subtitle">
                    Informatics Student • Web Developer • Tech Enthusiast
                </p>

                <div class="info-box">

                    <table class="table table-borderless profile-table">

                        <tr>
                            <td>
                                <span class="label-badge">Nama</span>
                            </td>
                            <td>Sultan Daffa Erfan Perdana</td>
                        </tr>

                        <tr>
                            <td>
                                <span class="label-badge">NIM</span>
                            </td>
                            <td>0110225142</td>
                        </tr>

                        <tr>
                            <td>
                                <span class="label-badge">TTL</span>
                            </td>
                            <td>Bogor, 18 Desember 2006</td>
                        </tr>

                        <tr>
                            <td>
                                <span class="label-badge">Alamat</span>
                            </td>
                            <td>Citayam, Bogor</td>
                        </tr>

                        <tr>
                            <td>
                                <span class="label-badge">Email</span>
                            </td>
                            <td>sultandaffa790@gmail.com</td>
                        </tr>

                    </table>

                </div>

                <p class="profile-desc">
                    Mahasiswa Informatika yang berfokus pada pengembangan sistem,
                    UI/UX modern, serta implementasi teknologi untuk menciptakan
                    solusi digital yang efisien dan modern.
                </p>

            </div>

        </div>

    </div>

</div>