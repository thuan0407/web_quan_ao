<?php require_once __DIR__ .'/../navbar.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Thêm sản phẩm</title>

<style>
    .thung_chua{
        max-width:100%;
        display:grid;
        grid-template-columns:repeat(4,1fr);
        gap:20px;
    }
    .noi_dung{ width:100%; }

    span.loi{
        color:red;
        display:block;
        font-size:14px;
        margin-top:4px;
    }

    .form-control{ width:100%; box-sizing:border-box; }

    .input-group{
        display:flex;
        gap:6px;
        align-items:center;
        margin-bottom:8px;
    }
    .input-group input{ flex:1; }

    .btn-xoa{
        background:#dc3545;
        color:white;
        border:none;
        padding:6px 10px;
        cursor:pointer;
    }
    .btn-xoa:hover{ opacity:0.8; }

    #thung_anh, #thung_video, #thung_mau{
        display:flex;
        flex-direction:column;
    }
        .preview-box{
        display:flex;
        flex-wrap:wrap;
        gap:10px;
        margin-bottom:10px;
    }
    .preview-item{
        position:relative;
    }
    .preview-item img,
    .preview-item video{
        width:120px;
        height:120px;
        object-fit:cover;
        border-radius:8px;
        border:1px solid #ccc;
    }
    .btn-remove-preview{
        position:absolute;
        top:-6px;
        right:-6px;
        background:red;
        color:white;
        border:none;
        border-radius:50%;
        width:22px;
        height:22px;
        cursor:pointer;
        font-size:12px;
    }
    textarea{
        height: 500px;
        resize: none;
    }
</style>
</head>

<body>
<div class="noi_dung_dieu_huong">

<?php if(!empty($_SESSION['them_than_cong'])): ?>
    <div id="thong_bao" class="alert alert-success">
        <?= $_SESSION['them_than_cong'] ?>
    </div>
    <?php unset($_SESSION['them_than_cong']) ?>
<?php endif; ?>

<h2>Thêm sản phẩm mới</h2><br>

<form method="POST" enctype="multipart/form-data">
<div class="thung_chua">

<!-- CỘT 1 -->
<div class="noi_dung">
    <h3>Nội dung</h3>

    <label>Tên sản phẩm</label>
    <input type="text" class="form-control mb-3" name="ten" id="ten">
    <span class="loi" id="err_ten"></span>

    <label>Danh mục</label>
    <select name="id_danh_muc" class="form-control mb-3" id="id_danh_muc">
        <option value="" disabled selected>--Chọn danh mục--</option>
        <?php foreach($danh_muc_sp as $dm): ?>
            <option value="<?= $dm->id ?>"><?= $dm->ten ?></option>
        <?php endforeach; ?>
    </select>
    <span class="loi" id="err_id_danh_muc"></span>

    <label>Giảm giá</label>
    <input type="text" class="form-control mb-3" name="giam_gia" id="giam_gia">
    <span class="loi" id="err_giam_gia"></span>

    <label>Ảnh đại diện</label>
    <input type="file" class="form-control mb-3" name="anh" id="anh" accept="image/*">
    <div id="preview_anh_chinh" class="preview-box"></div>
    <span class="loi" id="err_anh"></span>

    <label>Mô tả</label>
    <textarea name="mo_ta" id="mo_ta" class="form-control mb-3"></textarea>
    <span class="loi" id="err_mo_ta"></span>
</div>

<!-- CỘT 2 -->
<div class="noi_dung">
    <h3>Album ảnh</h3>
    <div id="preview_anh_phu" class="preview-box"></div>
    <div id="thung_anh">
        <div class="input-group">
            <input type="file" name="anh_phu[]" class="form-control anh_phu" accept="image/*" required>
        </div>
    </div>
    <button type="button" class="btn btn-success" onclick="them_anh()">Thêm ảnh</button>
</div>

<!-- CỘT 3 -->
<div class="noi_dung">
    <h3>Album video</h3>
    <div id="preview_video" class="preview-box"></div>
    <div id="thung_video">
        <div class="input-group">
            <input type="file" name="video[]" class="form-control video" accept="video/*" required>
        </div>
    </div>
    <button type="button" class="btn btn-success" onclick="them_video()">Thêm video</button>
</div>

<!-- CỘT 4 -->
<div class="noi_dung">
    <h3>Màu sắc</h3>
    <div id="thung_mau">
        <div class="input-group">
            <input type="text" name="mau[]" class="form-control mau" placeholder="Nhập màu" required>
            <input type="file" name="anh_mau[]" class="form-control anh_mau" required>
        </div>
    </div>
    <button type="button" class="btn btn-success" onclick="them_mau()">Thêm màu</button>
</div>

<!-- NÚT -->
<div>
    <a href="?action=quan_ly_san_pham" class="btn btn-dark">Quay lại</a>
    <button type="button" class="btn btn-primary" onclick="kiem_tra()">Thêm sản phẩm</button>
</div>

</div>
</form>
</div>

<script>
// ===== VALIDATE =====
function kiem_tra(){
    let k_tra = true;

    document.querySelectorAll(".loi").forEach(s => s.innerHTML="");

    const ten = document.getElementById('ten').value.trim();
    const id_danh_muc = document.getElementById('id_danh_muc').value;
    const giam_gia = document.getElementById('giam_gia').value.trim();
    const mo_ta = document.getElementById('mo_ta').value.trim();
    const anh = document.getElementById('anh').value;

    if(!ten){ 
        err_ten.innerHTML="Không được bỏ trống tên";
         k_tra=false; 
    }else if(ten.length>255){
        err_giam_gia.innerHTML="Tên không được vượt quá 255 ký tự"; 
        k_tra=false; 
    }

    if(!giam_gia){ 
        err_giam_gia.innerHTML="Không được bỏ trống giảm giá"; 
        k_tra=false; 
    }
    if(!mo_ta){ 
        err_mo_ta.innerHTML="Không được bỏ trống mô tả"; k_tra=false; 
    }
    if(!anh){ 
        err_anh.innerHTML="Chưa chọn ảnh đại diện"; 
        k_tra=false; 
    }
    if(!id_danh_muc){ 
        err_id_danh_muc.innerHTML="Chưa chọn danh mục"; 
        k_tra=false; 
    }

    document.querySelectorAll(".anh_phu").forEach(input=>{
        if(!input.value){ k_tra=false; input.insertAdjacentHTML("afterend","<span class='loi'>Chưa chọn ảnh phụ</span>"); }
    });

    document.querySelectorAll(".video").forEach(input=>{
        if(!input.value){ k_tra=false; input.insertAdjacentHTML("afterend","<span class='loi'>Chưa chọn video</span>"); }
    });

    document.querySelectorAll(".mau").forEach(input=>{
        if(!input.value.trim()){ k_tra=false; input.insertAdjacentHTML("afterend","<span class='loi'>Chưa nhập màu</span>"); }
    });

    document.querySelectorAll(".anh_mau").forEach(input=>{
        if(!input.value.trim()){k_tra =false; input.insertAdjacentHTML("afterend","<span class='loi'>Không được bỏ trống</span>");}
    })

    if(k_tra) document.querySelector("form").submit();
}

// ===== THÊM ĐỘNG =====
function them_anh(){
    const group = document.createElement("div");
    group.className="input-group";
    group.innerHTML = `
        <input type="file" name="anh_phu[]" class="form-control anh_phu" accept="image/*" required>
        <button type="button" class="btn-xoa" onclick="this.parentElement.remove()">X</button>
    `;
    thung_anh.appendChild(group);
}

function them_video(){
    const group = document.createElement("div");
    group.className="input-group";
    group.innerHTML = `
        <input type="file" name="video[]" class="form-control video" accept="video/*" required>
        <button type="button" class="btn-xoa" onclick="this.parentElement.remove()">X</button>
    `;
    thung_video.appendChild(group);
}

function them_mau(){
    const group = document.createElement("div");
    group.className="input-group";
    group.innerHTML = `
        <input type="text" name="mau[]" class="form-control mau" placeholder="Nhập màu" required>
        <input type="file" name="anh_mau[]" class="form-control anh_mau" required>
        <button type="button" class="btn-xoa" onclick="this.parentElement.remove()">X</button>
    `;
    thung_mau.appendChild(group);
}

// Ẩn thông báo
const tb = document.getElementById("thong_bao");
if(tb){ setTimeout(()=> tb.style.display="none",3000); }
</script>


<script>
    // ===== PREVIEW ẢNH CHÍNH =====
    document.getElementById("anh").addEventListener("change", function(e){
        const box = document.getElementById("preview_anh_chinh");
        box.innerHTML = "";
        const file = e.target.files[0];
        if(file){
            const reader = new FileReader();
            reader.onload = function(ev){
                box.innerHTML = `<div class="preview-item">
                                    <img src="${ev.target.result}">
                                </div>`;
            }
            reader.readAsDataURL(file);
        }
    });

    // ===== PREVIEW ẢNH PHỤ =====
    document.addEventListener("change", function(e){
        if(e.target.classList.contains("anh_phu")){
            const box = document.getElementById("preview_anh_phu");
            box.innerHTML = "";

            document.querySelectorAll(".anh_phu").forEach(input=>{
                if(input.files[0]){
                    const reader = new FileReader();
                    reader.onload = function(ev){
                        const div = document.createElement("div");
                        div.className = "preview-item";
                        div.innerHTML = `<img src="${ev.target.result}">`;
                        box.appendChild(div);
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            });
        }
    });

    // ===== PREVIEW VIDEO =====
    document.addEventListener("change", function(e){
        if(e.target.classList.contains("video")){
            const box = document.getElementById("preview_video");
            box.innerHTML = "";

            document.querySelectorAll(".video").forEach(input=>{
                if(input.files[0]){
                    const url = URL.createObjectURL(input.files[0]);
                    const div = document.createElement("div");
                    div.className = "preview-item";
                    div.innerHTML = `<video src="${url}" controls></video>`;
                    box.appendChild(div);
                }
            });
        }
    });
</script>




</body>
</html>
