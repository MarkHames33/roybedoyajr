<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($page_title) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700;800&family=Quicksand:wght@500;600;700&display=swap" rel="stylesheet">
<style>
	* { box-sizing: border-box; }
	body {
		margin: 0;
		min-height: 100vh;
		font-family: 'Quicksand', sans-serif;
		background: radial-gradient(ellipse at top, #2b2f77 0%, #191b45 55%, #0e0f2b 100%);
		background-attachment: fixed;
		overflow-x: hidden;
		display: flex;
		align-items: center;
		justify-content: center;
		padding: 40px 16px;
		position: relative;
	}
	.stars, .stars::after {
		content: "";
		position: fixed;
		top: 0; left: 0; right: 0; bottom: 0;
		background-image:
			radial-gradient(2px 2px at 20px 30px, #fff, transparent),
			radial-gradient(2px 2px at 90px 90px, #fff, transparent),
			radial-gradient(1.5px 1.5px at 160px 40px, #ffe9a8, transparent),
			radial-gradient(2px 2px at 230px 120px, #fff, transparent),
			radial-gradient(1.5px 1.5px at 300px 60px, #fff, transparent),
			radial-gradient(2px 2px at 40px 180px, #ffe9a8, transparent),
			radial-gradient(1.5px 1.5px at 340px 200px, #fff, transparent);
		background-repeat: repeat;
		background-size: 380px 220px;
		opacity: .8;
		animation: twinkle 4s ease-in-out infinite alternate;
		pointer-events: none;
		z-index: 0;
	}
	@keyframes twinkle { from { opacity: .5; } to { opacity: 1; } }

	.moon {
		position: fixed;
		top: 6%;
		right: 8%;
		font-size: clamp(50px, 8vw, 90px);
		filter: drop-shadow(0 0 25px rgba(255, 235, 160, 0.55));
		z-index: 0;
	}
	.cow {
		position: fixed;
		top: 14%;
		right: 18%;
		font-size: clamp(28px, 4vw, 44px);
		animation: jump 2.6s ease-in-out infinite;
		z-index: 0;
	}
	@keyframes jump {
		0%, 100% { transform: translate(0, 0) rotate(0deg); }
		50% { transform: translate(-18px, -34px) rotate(-8deg); }
	}
	.cloud {
		position: fixed;
		font-size: 40px;
		opacity: .85;
		z-index: 0;
	}
	.cloud.c1 { top: 12%; left: 6%; animation: drift 22s linear infinite; }
	.cloud.c2 { top: 30%; left: 78%; animation: drift 28s linear infinite reverse; }
	.cloud.c3 { bottom: 10%; left: 14%; animation: drift 26s linear infinite; }
	@keyframes drift {
		0% { transform: translateX(0); }
		50% { transform: translateX(30px); }
		100% { transform: translateX(0); }
	}

	.book {
		position: relative;
		z-index: 1;
		background: #fffaf0;
		border-radius: 22px;
		padding: 44px 46px 36px;
		max-width: 560px;
		width: 100%;
		text-align: center;
		box-shadow: 0 25px 60px rgba(0,0,0,0.45), 0 0 0 8px #ffd76a, 0 0 0 12px #b5762a;
	}
	.rhyme {
		font-family: 'Baloo 2', cursive;
		color: #7a4a12;
		font-size: 15px;
		line-height: 1.7;
		background: #fff2d6;
		border: 2px dashed #e3b25a;
		border-radius: 14px;
		padding: 14px 18px;
		margin: 0 0 22px;
	}
	h1 {
		font-family: 'Baloo 2', cursive;
		color: #d1497a;
		font-size: clamp(24px, 4vw, 32px);
		margin: 0 0 4px;
	}
	.sub {
		color: #7c6a8f;
		margin: 0 0 26px;
		font-weight: 600;
	}
	.badge {
		display: inline-block;
		background: #e7f7ec;
		color: #2e8b57;
		border: 2px solid #bfe8cc;
		border-radius: 30px;
		padding: 6px 16px;
		font-size: 12px;
		font-weight: 700;
		letter-spacing: .4px;
		margin-bottom: 22px;
	}
	nav a {
		display: inline-block;
		margin: 6px 8px;
		padding: 12px 24px;
		background: linear-gradient(135deg, #ff8fab, #d1497a);
		color: #fff;
		text-decoration: none;
		border-radius: 30px;
		font-family: 'Baloo 2', cursive;
		font-weight: 700;
		font-size: 15px;
		box-shadow: 0 6px 14px rgba(209,73,122,0.35);
		transition: transform .15s ease;
	}
	nav a.alt {
		background: linear-gradient(135deg, #7ec8e3, #3a86c8);
		box-shadow: 0 6px 14px rgba(58,134,200,0.35);
	}
	nav a:hover { transform: translateY(-2px) scale(1.03); }

	.denied {
		margin-top: 20px;
		padding: 14px 18px;
		background: #ffe3ea;
		color: #a3184e;
		border: 2px solid #ffb8cd;
		border-radius: 14px;
		font-size: 14px;
		font-weight: 600;
	}
	.hint {
		margin-top: 24px;
		font-size: 13px;
		color: #8a7a5f;
		background: #fbf3df;
		border: 1px solid #eddcac;
		padding: 12px 16px;
		border-radius: 12px;
	}
	.hint code {
		background: #fff;
		border-radius: 6px;
		padding: 2px 6px;
	}
</style>
</head>
<body>
	<div class="stars"></div>
	<div class="cloud c1">☁️</div>
	<div class="cloud c2">☁️</div>
	<div class="cloud c3">☁️</div>
	<div class="moon">🌙</div>
	<div class="cow">🐄</div>

	<main class="book">
		<p class="rhyme">
			"Hey diddle diddle, the cat and the fiddle, the cow jumped over the moon" —
			the theme behind this portal's design.
		</p>

		<span class="badge">STUDENT INFORMATION PORTAL</span>
		<h1>Welcome, <?= htmlspecialchars($student['name']) ?></h1>
		<p class="sub">Over the Moon Student Portal — LavaLust Web Systems Laboratory Activity</p>

		<?php if (isset($_GET['denied'])): ?>
			<div class="denied">
				Access restricted. Your session has not yet been verified for the
				Student Profile record. Please use the verified profile link below to continue.
			</div>
		<?php endif; ?>

		<nav>
			<a href="<?= site_url('student') ?>">Home</a>
			<a class="alt" href="<?= site_url('student/profile') ?>?rhyme=moonjump">View My Profile</a>
		</nav>

		<div class="hint">
			The Student Profile page is protected by <strong>StudentMiddleware</strong>.
			Your access token is included automatically the first time you follow the
			"View My Profile" link (<code>?rhyme=moonjump</code>); after that, access is
			remembered for the rest of your session.
		</div>
	</main>
</body>
</html>
