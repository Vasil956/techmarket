<!doctype html>
<html lang="bg">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title','TechMarket'); ?> - TechMarket</title>
    <style>
        :root{--blue:#0b5cff;--dark:#101828;--muted:#667085;--bg:#f5f7fb;--card:#fff;--green:#12b76a;--red:#f04438}*{box-sizing:border-box}body{margin:0;font-family:Inter,system-ui,Segoe UI,Arial,sans-serif;background:var(--bg);color:var(--dark)}a{text-decoration:none;color:inherit}.container{max-width:1180px;margin:auto;padding:0 20px}.top{background:#111827;color:white}.top .container{display:flex;align-items:center;justify-content:space-between;padding:16px 20px}.logo{font-weight:900;font-size:24px;letter-spacing:-1px}.logo span{color:#60a5fa}.nav{display:flex;gap:18px;align-items:center}.nav a{color:#e5e7eb}.badge{background:var(--blue);padding:6px 10px;border-radius:999px;color:white}.hero{padding:54px 0;background:linear-gradient(120deg,#111827,#0b5cff);color:white}.hero h1{font-size:46px;line-height:1;margin:0 0 14px;max-width:760px}.hero p{font-size:18px;max-width:660px;color:#e5e7eb}.btn{display:inline-block;background:var(--blue);color:#fff;padding:12px 18px;border:0;border-radius:12px;font-weight:800;cursor:pointer}.btn.light{background:white;color:#111827}.btn.ghost{background:#eef4ff;color:#0b5cff}.grid{display:grid;gap:22px}.grid.cards{grid-template-columns:repeat(auto-fit,minmax(245px,1fr))}.section{padding:34px 0}.card{background:var(--card);border-radius:22px;padding:20px;box-shadow:0 14px 34px rgba(16,24,40,.08);border:1px solid #edf0f5}.product-img{height:130px;display:flex;align-items:center;justify-content:center;font-size:70px;background:#f2f6ff;border-radius:18px;margin-bottom:14px}.muted{color:var(--muted)}.price{font-size:24px;font-weight:900}.old{text-decoration:line-through;color:#98a2b3;margin-left:8px}.row{display:flex;gap:16px;align-items:center;justify-content:space-between}.filters{display:flex;gap:10px;flex-wrap:wrap;margin:18px 0}.input,select,textarea{width:100%;padding:12px 14px;border:1px solid #d0d5dd;border-radius:12px;background:#fff}.table{width:100%;border-collapse:collapse}.table th,.table td{border-bottom:1px solid #eaecf0;padding:14px;text-align:left}.alert{background:#ecfdf3;color:#027a48;padding:12px 16px;border-radius:12px;margin:18px 0}.danger{background:var(--red)}.footer{padding:24px 0;color:#667085}.checkout{grid-template-columns:1.3fr .7fr}@media(max-width:800px){.hero h1{font-size:34px}.checkout{grid-template-columns:1fr}.top .container{display:block}.nav{margin-top:12px;flex-wrap:wrap}}
        .pager{
            margin-top:24px;
            display:flex;
            align-items:center;
            justify-content:center;
            gap:12px;
            flex-wrap:wrap;
        }

        .pager-btn{
            background:#fff;
            border:1px solid #d0d5dd;
            border-radius:12px;
            padding:10px 14px;
            font-weight:800;
            color:#101828;
            box-shadow:0 8px 20px rgba(16,24,40,.06);
        }

        .pager-btn:hover{
            background:#eef4ff;
            color:#0b5cff;
        }

        .pager-btn.disabled{
            opacity:.45;
            cursor:not-allowed;
        }

        .pager-info{
            color:#667085;
            font-weight:700;
        }
    </style>
</head>
<body>
<header class="top"><div class="container"><a class="logo" href="<?php echo e(route('home')); ?>">Tech<span>Market</span></a><nav class="nav"><a href="<?php echo e(route('products.index')); ?>">Продукти</a><a href="<?php echo e(route('cart.index')); ?>">Количка <span class="badge"><?php echo e(array_sum(session('cart', []))); ?></span></a></nav></div></header>
<?php if(session('success')): ?><div class="container"><div class="alert"><?php echo e(session('success')); ?></div></div><?php endif; ?>
<?php echo $__env->yieldContent('content'); ?>
<footer class="footer"><div class="container">© <?php echo e(date('Y')); ?> TechMarket</div></footer>
</body>
</html><?php /**PATH C:\Users\User\Desktop\TechMarket\resources\views/layouts/app.blade.php ENDPATH**/ ?>