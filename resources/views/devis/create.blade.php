<h2 style="text-align:center; margin-top:20px; color:#2c3e50;">
📄 طلب Devis
</h2>

<style>
body{
    font-family: Arial;
    background:#f4f6fb;
}

/* form */
form{
    max-width:900px;
    margin:20px auto;
    background:#fff;
    padding:25px;
    border-radius:12px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

/* labels */
label{
    font-weight:bold;
    display:block;
    margin-bottom:6px;
    color:#333;
}

/* inputs */
input[type="number"],
input[type="text"],
select{
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border:1px solid #ddd;
    border-radius:8px;
    outline:none;
}

input:focus, select:focus{
    border-color:#4a90e2;
}

/* GRID IMAGES */
.paint-grid{
    display:grid;
    grid-template-columns: repeat(auto-fill, minmax(140px,1fr));
    gap:20px;
}

/* CARD */
.paint-card{
    text-align:center;
    cursor:pointer;
    border:2px solid #ddd;
    padding:10px;
    border-radius:12px;
    transition:0.3s;
    background:#fff;
}

.paint-card:hover{
    border-color:#4a90e2;
    transform:scale(1.05);
}

/* hide radio */
input[type="radio"]{
    display:none;
}

/* SELECTED EFFECT */
input[type="radio"]:checked + img{
    outline:3px solid #4a90e2;
}

/* IMAGE */
.paint-card img{
    width:100%;
    height:120px;
    object-fit:cover;
    border-radius:8px;
}

/* button */
button{
    width:100%;
    padding:12px;
    background:#4a90e2;
    color:white;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#2f6fc2;
}

/* MODAL */
.modal{
    display:none;
    position:fixed;
    z-index:999;
    left:0;
    top:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.85);
    justify-content:center;
    align-items:center;
}

.modal img{
    max-width:90%;
    max-height:90%;
    border-radius:12px;
}

.close{
    position:absolute;
    top:20px;
    right:30px;
    color:white;
    font-size:35px;
    cursor:pointer;
}    body {
        background-image: url('/images/painter4.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed; /* مهم باش تبقى ثابتة */
        min-height: 100vh;
    }
</style>

<form method="POST" action="/devis">
@csrf

<label>👤 الاسم الكامل:</label>
<input type="text" name="name" placeholder="دخل الاسم ديالك" required>

<label>📞 رقم الهاتف:</label>
<input type="text" name="phone" placeholder="06XXXXXXXX" required>

<label>نوع المكان:</label>
<select name="type_peinture">
    <option value="interieur">داخل</option>
    <option value="exterieur">خارج</option>
</select>

<label>المساحة:</label>
<input type="number" name="surface" required>

<h3>🎨 اختار الصباغة:</h3>

<div class="paint-grid">

@foreach($peintures as $p)
<label class="paint-card">

    <input type="radio" name="image" value="{{ $p->image }}">

    <img src="{{ asset('storage/'.$p->image) }}" onclick="openImage(this.src)">

    <p>{{ $p->name }}</p>

</label>
@endforeach

</div>

<h3>✍️ أو كتب اسم خاص:</h3>
<input type="text" name="custom_peinture" placeholder="مثلا: bleu ciel...">

<button type="submit">📤 إرسال الطلب</button>

</form>

<!-- MODAL -->
<div id="imageModal" class="modal" onclick="closeImage()">
    <span class="close">&times;</span>
    <img id="modalImg">
</div>

<!-- JS -->
<script>
// zoom image
function openImage(src){
    document.getElementById("imageModal").style.display = "flex";
    document.getElementById("modalImg").src = src;
}

function closeImage(){
    document.getElementById("imageModal").style.display = "none";
}

// validation
document.querySelector("form").addEventListener("submit", function(e){

    let phone = document.querySelector('input[name="phone"]').value;
    let name = document.querySelector('input[name="name"]').value;

    if(name.length < 3){
        alert("⚠️ الاسم خاص يكون فيه 3 حروف على الأقل");
        e.preventDefault();
    }

    if(!/^0[5-7][0-9]{8}$/.test(phone)){
        alert("⚠️ رقم الهاتف غير صحيح");
        e.preventDefault();
    }

});
</script>