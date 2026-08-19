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
		padding: 40px 16px;
		display: flex;
		justify-content: center;
		position: relative;
		overflow-x: hidden;
	}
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
		top: 12%;
		right: 20%;
		font-size: clamp(30px, 5vw, 46px);
		animation: jump 2.6s ease-in-out infinite;
		z-index: 0;
	}
	@keyframes jump {
		0%, 100% { transform: translate(0, 0) rotate(0deg); }
		50% { transform: translate(-16px, -30px) rotate(-8deg); }
	}

	.scroll {
		position: relative;
		z-index: 1;
		background: #fffaf0;
		border-radius: 20px;
		max-width: 600px;
		width: 100%;
		overflow: hidden;
		box-shadow: 0 25px 60px rgba(0,0,0,0.45), 0 0 0 8px #7ec8e3, 0 0 0 12px #2c6b96;
		height: fit-content;
	}
	.header {
		background: linear-gradient(135deg, #ff8fab, #d1497a);
		color: #fff;
		padding: 34px 36px 26px;
		text-align: center;
	}
	.header .emoji { font-size: 40px; margin-bottom: 6px; }
	.header h1 {
		font-family: 'Baloo 2', cursive;
		margin: 0 0 6px;
		font-size: clamp(20px, 4vw, 26px);
	}
	.header p { margin: 0; opacity: .9; font-weight: 600; font-size: 14px; }
	.badge {
		display: inline-block;
		margin-top: 12px;
		background: rgba(255,255,255,0.22);
		padding: 5px 14px;
		border-radius: 20px;
		font-size: 12px;
		font-weight: 700;
		letter-spacing: .4px;
	}
	.desc {
		padding: 20px 32px 6px;
		color: #6b5a45;
		font-style: italic;
		font-size: 14px;
		line-height: 1.6;
	}
	table { width: 100%; border-collapse: collapse; }
	td {
		padding: 12px 32px;
		border-bottom: 1px dashed #eddcac;
		font-size: 14.5px;
		color: #4a3f2c;
	}
	td.label {
		color: #b5762a;
		width: 42%;
		font-weight: 700;
		font-family: 'Baloo 2', cursive;
		font-size: 13.5px;
	}
	.desc + table { margin-top: 10px; }
	nav { padding: 22px 32px 30px; text-align: center; }
	nav a {
		display: inline-block;
		margin: 4px 6px;
		padding: 11px 22px;
		background: linear-gradient(135deg, #7ec8e3, #3a86c8);
		color: #fff;
		text-decoration: none;
		border-radius: 30px;
		font-family: 'Baloo 2', cursive;
		font-weight: 700;
		font-size: 14px;
		box-shadow: 0 6px 14px rgba(58,134,200,0.35);
	}
	nav a.alt {
		background: linear-gradient(135deg, #ff8fab, #d1497a);
		box-shadow: 0 6px 14px rgba(209,73,122,0.35);
	}
	nav a:hover { filter: brightness(1.05); }
	nav a.social { background: #4a3f2c; box-shadow: none; }
</style>
</head>
<body>
	<div class="moon">🌙</div>
	<div class="cow">🐄</div>

	<main class="scroll">
		<div class="header">
			<div class="emoji">🌙🐄</div>
			<h1>Student Profile</h1>
			<p>Over the Moon Student Information Portal — Verified Record</p>
			<span class="badge">Access verified by StudentMiddleware</span>
		</div>

		<p class="desc"><?= htmlspecialchars($student['description']) ?></p>

		<table>
			<tr><td class="label">Student ID</td><td><?= htmlspecialchars($student['student_id']) ?></td></tr>
			<tr><td class="label">Name</td><td><?= htmlspecialchars($student['name']) ?></td></tr>
			<tr><td class="label">Course</td><td><?= htmlspecialchars($student['course']) ?></td></tr>
			<tr><td class="label">Year Level</td><td><?= htmlspecialchars($student['year']) ?></td></tr>
			<tr><td class="label">Section</td><td><?= htmlspecialchars($student['section']) ?></td></tr>
			<tr><td class="label">Email</td><td><?= htmlspecialchars($student['email']) ?></td></tr>
			<tr><td class="label">Status</td><td><?= htmlspecialchars($student['status']) ?></td></tr>
			<tr><td class="label">Address</td><td><?= htmlspecialchars($student['address']) ?></td></tr>
			<tr><td class="label">Contact Number</td><td><?= htmlspecialchars($student['contact']) ?></td></tr>
			<tr><td class="label">Skills</td><td><?= htmlspecialchars($student['skills']) ?></td></tr>
			<tr><td class="label">Hobbies</td><td><?= htmlspecialchars($student['hobbies']) ?></td></tr>
			<tr>
				<td class="label">Social Links</td>
				<td>
					<a href="<?= htmlspecialchars($student['facebook']) ?>" target="_blank" rel="noopener">Facebook</a> ·
					<a href="<?= htmlspecialchars($student['github']) ?>" target="_blank" rel="noopener">GitHub</a>
				</td>
			</tr>
		</table>

		<nav>
			<a href="<?= site_url('student') ?>">Home</a>
			<a class="alt" href="<?= site_url('student/profile') ?>">Profile</a>
		</nav>
	</main>
</body>
</html>
