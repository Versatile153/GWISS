<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
		integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
		crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="style.css" />
	  <title>Hidden Treasures High School, Okwojo Ngwo</title>
<meta name="title" content="Hidden Treasures High School, Okwojo Ngwo">
<meta name="description" content="Nurturing students in Okwojo Ngwo through intellectual, physical, and moral growth with a strong STEM foundation and hands-on innovation.">

<meta property="og:type" content="website">
<meta property="og:url" content="https://hiddentreasureshighschool.com.ng/">
<meta property="og:title" content="Hidden Treasures High School, Okwojo Ngwo">
<meta property="og:description" content="Founded in 2006, we provide peace of mind to parents by fostering intellectual, physical, and moral development in students. Our STEM focus and robotics lab support hands-on, tech-driven learning.">
<meta property="og:image" content="https://i.imgur.com/sdFqLkN.jpeg">

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:url" content="https://hiddentreasureshighschool.com.ng/">
<meta name="twitter:title" content="Hidden Treasures High School, Okwojo Ngwo">
<meta name="twitter:description" content="Exceptional STEM education with state-of-the-art facilities and a focus on well-rounded student growth in Okwojo Ngwo.">
<meta name="twitter:image" content="https://i.imgur.com/sdFqLkN.jpeg">
    <!-- Favicon -->
    <link href="https://i.imgur.com/sdFqLkN.jpeg" rel="icon">

	<style>
	    @import url("https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap");
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

:root {
  --light: #fff;
  --grey: #f7f7f7;
  --dark-grey: #7e7e7e;

  --gray-100: #ececec;
  --gray-200: #6e6e6eaf;
  --gray-300: #3b3b3b;
  --gray-400: #1f1f1f;
  --gray-dark: #335372;
  --dark-shadow-color: #00000096;

  --red-soft: #ff00001a;
  --red-100: #ff5959;
  --red-200: #fa0000;
  --red-300: #af0000;
  --red-400: #3f0000;

  --blue-soft: #eef3ff;
  --blue-soft-bg: #f7f9fc;
  --blue-100: #3d6de5;
  --blue-200: #437bff;
  --blue-300: #1a5fff;
  --blue-400: #074da3;

  --green-soft: #00ff0011;
  --green-100: #5dbb56;
  --green-200: #4caf4fe3;
  --green-300: #388e3c;
  --green-400: #1b5e20;
  --light-green: #0aca0a;

  --yellow-soft: #ffff001a;
  --yellow-100: #fbc02d;
  --yellow-200: #f9a825;
  --yellow-300: #f57f17;
  --yellow-400: #c65100;

  --color-primary: #437bff;
  --color-default: #c4c4c46b;
  --font-family: "jost Sans";

  --border-radius-2: 2px;
  --border-radius-5: 5px;
  --border-radius-10: 10px;
  --border-radius-15: 15px;
  --border-radius-30: 30px;
  --border-radius-100: 100%;

  --transition: 0.2s ease;
  --box-shadow-color: #2828280b;
}

/* PART 1 */
body.dark {
  --light: #0c0c0e;
  --grey: #1a1a1a;
  --dark: #fbfbfb;
  --box-shadow-color: #00000043;
}

body {
  font-family: "jost", sans-serif;
  background: var(--grey);
}

.container {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

.center-container {
  max-width: 1300px;
  width: 100%;
  padding: 26px 20px;
}

.main-container {
  display: flex;
  align-items: start;
  position: relative;
}

.card {
  width: 100%;
  height: 100%;
  background: var(--light);
  border: 1px solid var(--box-shadow-color);
  border-radius: 20px;
}



.shadow-overlay {
  background: var(--dark-shadow-color);
  backdrop-filter: blur(2px);
  width: 100%;
  height: 100%;
  position: fixed;
  z-index: 120;
  display: none;
}

body.dark .shadow-overlay {
  background: var(--dark-shadow-color);
}

.sidebar {
  display: flex;
  align-items: center;
  flex-direction: column;
  position: fixed;
  top: 0;
  left: 0;
  width: 280px;
  height: 100%;
  background: var(--light);
  border-right: 1px solid var(--grey);
  z-index: 1;
  transition: 0.3s ease-in-out;
  overflow-y: auto;
}

.hide {
  display: flex;
  align-items: start;
  flex-direction: column;
  width: 80px;
  box-shadow: 2px 0px 10px 2px var(--box-shadow-color);
  transition: 0.3s ease-in-out;
}

.sidebar::-webkit-scrollbar {
  display: none;
}

.sidebar::-webkit-scrollbar-thumb {
  background: var(--blue-200);
  border-radius: 30px;
}

.sidebar::-webkit-scrollbar-track {
  background: var(--light);
}

.sidebar-text {
  display: block;
  transition: opacity 0.3s ease;
}

.hide .sidebar-text {
  display: none;
  pointer-events: none;
  opacity: 0;
}

.sidebar li,
a {
  text-decoration: none;
  list-style-type: none;
}

.sidebar-header-container {
  display: flex;
  align-items: center;
  justify-content: space-between;
  width: 100%;
  padding: 0px 10px;
  position: sticky;
  background: var(--light);
  top: 0;
  left: 0;
  box-shadow: 0 0 10px 0 var(--box-shadow-color);
  border-bottom: 1px solid var(--box-shadow-color);
}

.logo-container {
  display: flex;
  align-items: center;
  justify-content: start;
  font-size: 24px;
  font-weight: 700;
  gap: 5px;
  color: var(--dark);
  background: var(--light);
  width: 100%;
  height: 70px;
  padding: 0px 0px;
  box-sizing: content-box;
}

.hide .logo-container {
  justify-content: center;
}

.logo-container i {
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 17px;
  background: var(--blue-200);
  color: #fff;
  border-radius: 5px;
  padding: 10px;
}

.hide .logo-container i {
  width: 100%;
  padding: 10px 0px;
}

.logo-text {
  font-size: 22px;
  color: var(--dark);
}

.close-btn {
  display: none;
  font-size: 18px;
  background: none;
  border: none;
  padding: 20px;
  cursor: pointer;
  position: absolute;
  top: 0px;
  color: var(--dark);
  right: 5px;
}

.side-menu {
  display: flex;
  align-items: start;
  justify-content: center;
  flex-direction: column;
  width: 100%;
  margin-top: 3rem;
  padding: 10px;
}

.side-menu.top {
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
  gap: 10px;
}

.side-menu li {
  height: 48px;
  width: 100%;
  padding: 0px 0px;
  border-radius: 10px;
}

.side-menu li a {
  display: flex;
  align-items: center;
  justify-content: start;
  height: 100%;
  width: 100%;
  font-weight: 380;
  font-size: 15px;
  color: var(--dark);
  gap: 8px;
  padding: 10px;
  border-radius: 10px;
  white-space: nowrap;
  overflow: hidden;
  transition: 0.3s ease;
}

.hide .side-menu li a {
  justify-content: center;
}

.side-menu.top li.active a {
  background: var(--blue-200);
  color: var(--light);
}

.side-menu.top li a:hover {
  outline: none;
  color: var(--blue-100);
  background: var(--blue-soft);
}

body.dark .side-menu.top li a:hover {
  color: var(--white);
  background: var(--blue-400);
}

.side-menu.bottom li a {
  transition: 0.3s ease;
}

.side-menu.bottom li a.logout {
  color: var(--red-200);
}

.side-menu li a i {
  display: flex;
  justify-content: center;
}








.content {
  position: relative;
  width: calc(100% - 280px);
  left: 280px;
  transition: 0.3s ease;
}
.hide ~ .content {
  width: calc(100% - 80px);
  left: 80px;
}


/* NAVBAR */
.content nav {
  display: flex;
  align-items: center;
  justify-content: space-between;
  height: 70px;
  box-shadow: 20px 0px 10px 3px var(--box-shadow-color);
  background: var(--light);
  padding: 0 24px;
  grid-gap: 24px;
  position: sticky;
  top: 0;
  left: 0;
  z-index: 1;
}

.toggle-btn {
  border: none;
  background: none;
  cursor: pointer;
  color: var(--dark);
  font-size: 21px;
  transition: 0.5s ease-in-out;
}

.rotate {
  transform: rotate(90deg);
}


.nav-left {
  display: flex;
  align-items: center;
  gap: 20px;
}

.nav-left nav a {
  color: var(--dark);
}

.nav-links {
  display: flex;
  align-items: center;
  list-style-type: none;
  text-decoration: none;
  gap: 20px;
}

.nav-links a {
  color: var(--dark);
  font-size: 15px;
  font-weight: 380;
}

.nav-right {
  display: flex;
  align-items: center;
  gap: 20px;
}

.nav-left nav a {
  color: var(--dark);
}

.nav-search-btn {
  display: flex;
  justify-content: center;
  align-items: center;
  width: 36px;
  height: 100%;
  background: none;
  color: var(--dark);
  font-size: 18px;
  border: none;
  outline: none;
  border-radius: 0 36px 36px 0;
  cursor: pointer;
  font-size: 17px;
}

.modal-links-section {
  width: 100%;
  overflow-y: scroll;
}

.modal-links-section::-webkit-scrollbar {
  display: none;
}

.modal-header {
  color: var(--dark);
  font-size: 20px;
  padding: 0;
  font-weight: 400;
  padding: 5px 10px;
}

.modal-links {
  display: flex;
  align-items: start;
  flex-direction: column;
  gap: 4px;
  width: 100%;
  padding: 5px 27px;
  color: var(--dark);
}

.modal-links li {
  width: 100%;
  padding: 4px;
  font-size: 15px;
  color: var(--gray-300);
}

.modal-links a {
  display: block;
  width: 100%;
  text-decoration: none;
  color: var(--dark);
}

.modal-links a:hover {
  background-color: var(--blue-soft);
}

.full-link {
  color: var(--gray-200);
}

.form-main {
  display: flex;
  align-items: center;
  justify-content: center;
  position: fixed;
  top: -300vh;
  left: 0px;
  z-index: 120;
  width: 100%;
  height: 100vh;
  padding: 4rem;
  backdrop-filter: blur(2px);
  background: var(--dark-shadow-color);
  transition: 0.3s ease-in-out;
}

.show-form {
  top: 0vh;
}

.form-input-container {
  display: flex;
  align-items: start;
  justify-content: center;
  flex-direction: column;
  position: absolute;
  top: 50px;
  background: var(--light);
  width: 100%;
  max-width: 600px;
  height: 300px;
  border-radius: var(--border-radius-10);
  box-shadow: 2px 2px 12px 11px var(--box-shadow-color);
}

.input-main {
  display: flex;
  gap: 10px;
  align-items: start;
  justify-content: start;
  width: 100%;
  height: 100px;
  border-radius: 10px 10px 0 0;
  padding: 10px;
  background: var(--light);
  border-bottom: 1px solid var(--gray-100);
}

.form-input-container input {
  flex-grow: 1;
  padding: 0 16px;
  height: 40px;
  border: 1px solid var(--gray-200);
  background: var(--light);
  border-radius: 10px;
  outline: none;
  width: 100%;
  color: var(--dark);
}

.modal-close-btn {
  display: flex;
  justify-content: center;
  align-items: center;
  width: 40px;
  height: 40px;
  background: var(--blue-300);
  color: var(--light);
  font-size: 18px;
  border: none;
  outline: none;
  border-radius: 10px;
  cursor: pointer;
  font-size: 19px;
}
.notification {
  font-size: 20px;
  position: relative;
}

.notification i {
  color: var(--blue-200);
}
.notification .num {
  display: flex;
  justify-content: center;
  align-items: center;
  position: absolute;
  top: -6px;
  right: -6px;
  width: 18px;
  height: 18px;
  border-radius: 50%;
  border: 2px solid var(--light);
  background: var(--red-200);
  color: var(--light);
  font-weight: 700;
  font-size: 11px;
}
.content nav .profile img {
  width: 36px;
  height: 36px;
  object-fit: cover;
  border-radius: 50%;
}
.content nav .dark-mode {
  display: block;
  min-width: 50px;
  height: 25px;
  border-radius: 25px;
  background: var(--grey);
  cursor: pointer;
  position: relative;
}
.content nav .dark-mode::before {
  content: "";
  position: absolute;
  top: 2px;
  left: 2px;
  bottom: 2px;
  width: calc(25px - 4px);
  background: var(--blue-200);
  border-radius: 50%;
  transition: all 0.3s ease;
}

.content nav #dark-mode:checked + .dark-mode::before {
  left: calc(100% - (25px - 4px) - 2px);
}







/* PART 2 */

.info-cards-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(40px, 1fr));
  grid-gap: 20px;
  margin-top: 6px;
}

.info-cards-container .card {
  display: flex;
  align-items: center;
  gap: 20px;
  padding: 20px;
}

.info-cards-container .card i {
  display: flex;
  justify-content: center;
  align-items: center;
  width: 80px;
  height: 30px;
  border-radius: 10px;
  font-size: 36px;
  padding: 40px;
  background: var(--blue-soft);
  color: var(--blue-200);
}

body.dark .card i {
  background: var(--grey);
  color: var(--blue-300);
}

.info-number {
  font-size: 18px;
  color: var(--dark);
  font-weight: 600;
}

.info-type {
  font-size: 17px;
  color: var(--dark);
  font-weight: 400;
}

.chart-container{
  z-index: 0;
}

#barChart {
  width: 100%;
  z-index: 0;
}

.apexcharts-tooltip.apexcharts-theme-light {
  box-shadow: none;
  border: 1px solid #ffffff;
  padding: 2px;
  opacity: 1 !important;
}

.apexcharts-tooltip.apexcharts-theme-light .apexcharts-tooltip-title {
  display: none;
}

.apexcharts-xaxistooltip.apexcharts-xaxistooltip-bottom.apexcharts-theme-light {
  display: none;
}


.card-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  grid-gap: 16px;
  margin-bottom: 24px;
}

.card-head-text {
  color: var(--dark);
  font-size: 19px;
  font-weight: 600;
}

.card-description {
  color: var(--dark);
  font-size: 14px;
}


.content-container {
  display: flex;
  flex-wrap: wrap;
  gap: 22px;
  margin-top: 24px;
  width: 100%;
}

.order {
  flex-grow: 2;
  flex-basis: 500px;
  display: flex;
  flex-direction: column;
  align-items: stretch;
  border: 1px solid var(--box-shadow-color);
  box-shadow: 0px 2px 10px 1px var(--box-shadow-color);
  color: var(--dark);
  border-radius: 10px;
  background: var(--light);
  padding: 24px;
  overflow: auto;
}

.order::-webkit-scrollbar{
  display: none;
}

.order-half {
  display: flex;
  flex-direction: column;
  align-items: stretch;
  flex-grow: 1;
  flex-basis: 350px;
  border: 1px solid var(--box-shadow-color);
  box-shadow: 0px 2px 10px 1px var(--box-shadow-color);
  color: var(--dark);
  border-radius: 10px;
  background: var(--light);
  padding: 24px;
  overflow-x: auto;
}

.card-icon-container {
  display: flex;
  align-items: center;
  gap: 10px;
}

.card-icon-container i {
  font-size: 14px;
}
.content-container .order table {
  width: 100%;
  border-collapse: collapse;
}
.content-container .order table th {
  padding-bottom: 12px;
  font-size: 13px;
  text-align: left;
  border-bottom: 1px solid var(--grey);
}
.content-container .order table td {
  padding: 16px 0;
  font-size: 14px;
}
.content-container .order table tr td:first-child {
  display: flex;
  align-items: center;
  grid-gap: 12px;
  padding-left: 6px;
}
.content-container .order table td img {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  object-fit: cover;
}
.content-container .order table tbody tr {
  border-bottom: 1px solid var(--box-shadow-color);
}

.employee-details {
  display: flex;
  flex-direction: column;
  text-align: start;
}

.employee-name {
  font-weight: 500;
}

.employee-job {
  color: var(--dark-grey);
  font-weight: 400;
}

.status {
  font-size: 10px;
  padding: 6px 26px;

  border-radius: 20px;
  font-weight: 700;
}
.status.completed {
  background: var(--green-soft);
  color: var(--green-200);
}
.status.process {
  background: var(--yellow-soft);
  color: var(--yellow-200);
}
.status.pending {
  background: var(--red-soft);
  color: var(--red-100);
}


/* PART 3 */

.transaction {
  display: flex;
  width: 100%;
  padding-top: 30px;
}

.transaction-details {
  justify-content: space-between;
  display: flex;
  width: 100%;
}
.transaction-description {
  font-size: 14px;
  color: var(--dark);
}

.user-detail {
  width: 50%;
}
.rating-amount {
  display: flex;
  align-items: center;
  padding-bottom: 5px;
  margin-left: 5px;
  width: 50%;
  gap: 5px;
}

.progress-container {
  margin-left: 32px;
}
.transaction-img {
  width: 44px;
  height: 44px;
  border-radius: 30px;
}
.transaction-name {
  font-size: 14px;
  margin-left: 5px;
  margin-top: 3px;
}
.transaction-amount {
  font-size: 14px;
  margin-left: -5px;
}
.transaction-type {
  font-size: 12px;
  margin-left: 5px;
  color: var(--dark-grey);
}

.transaction-date {
  font-size: 12px;
  margin-top: -5px;
  color: var(--dark-grey);
}

.icon-green {
  color: var(--light-green);
  font-size: 14px;
}

.icon-red {
  color: var(--red-200);
  font-size: 14px;
}

.records-container {
  display: grid;
  justify-content: center;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
  width: 100%;
  height: fit-content;
}

.record {
  background-color: var(--grey);
  width: 100%;
  padding: 20px;
  height: 172px;
  border-radius: 10px;
}

.record-type {
  font-size: 17px;
  padding-bottom: 5px;
}

.record-amount {
  padding-bottom: 20px;
  font-size: 16px;
}

.record-description {
  font-size: 14px;
  font-weight: 400;
  color: var(--dark-grey);
  padding-bottom: 8px;
  margin-top: -7px;
}

.record-icon-container {
  position: relative;
  height: 100%;
}

.record-details {
  display: flex;
  align-items: center;
  font-size: 13px;
  gap: 5px;
  color: var(--dark);
}

.record-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
  position: absolute;
  right: 0px;
  top: 0px;
  color: var(--blue-200);
  background: var(--light);
  padding: 10px;
  min-width: 50px;
  border-radius: 10px;
}





/* PART 4 */

@media screen and (max-width: 1300px) {
  .info-cards-container {
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  }

  .close-btn {
    display: block;
  }

  .sidebar {
    width: 280px;
    z-index: 110;
  }

  .show-shadow {
    display: block;
    z-index: 10;
  }

  .nav-links {
    display: none;
  }

  .hide {
    left: -300px;
  }

  .hide ~ .content {
    width: 100%;
    left: 0;
  }

  .content {
    width: 100%;
    left: 0px;
  }

  .content nav {
    box-shadow: 2px 0px 10px 6px var(--box-shadow-color);
  }
}

@media screen and (max-width: 780px) {
}

@media screen and (max-width: 576px) {
  .form-input-container {
    max-width: 300px;
  }

  .show ~ .notification,
  .show ~ .profile {
    display: none;
  }

  .info-cards-container {
    grid-template-columns: 1fr;
  }
  .content-container .order table {
    min-width: 420px;
  }
}
	</style>
</head>

<body>
	<main class="main-container">
		<!-- PART 1 -->
		<div class="shadow-overlay"></div>
		<section class="sidebar">
			<span class="sidebar-header-container">
				<a href="#" class="logo-container">
				 <img height="50px" width="50px" src="https://i.imgur.com/sdFqLkN.jpeg" alt="Logo">
					<span class="sidebar-text logo-text">HTS</span>
				</a>

				<button class="close-btn"><i class="fas fa-xmark"></i></button>
			</span>
			<ul class="side-menu top">
				<li class="active">
					<a href="#"  style="background:#BD5B1F; color:white;">
						<i class="fas fa-tachometer-alt"></i>
						<span class="sidebar-text">Dashboard</span>
					</a>
				</li>

				<li>
					<a href="#">
						<i class="fas fa-comment-dots"></i>
						<span class="sidebar-text">Teachers</span>
					</a>
				</li>

				<li>
					<a href="#">
						<i class="fas fa-chart-pie"></i>
						<span class="sidebar-text">Students</span>
					</a>
				</li>

				<li>
					<a href="#">
						<i class="fas fa-store"></i>
						<span class="sidebar-text">Resuts</span>
					</a>
				</li>

				<li>
					<a href="#">
						<i class="fas fa-envelope"></i>
						<span class="sidebar-text">Curriculum</span>
					</a>
				</li>


				<li>
					<a href="#">
						<i class="fas fa-comments"></i>
						<span class="sidebar-text">E Learning</span>
					</a>
				</li>



				<li>
					<a href="#">
						<i class="far fa-calendar"></i>
						<span class="sidebar-text">Admin</span>
					</a>
				</li>

				<li>
					<a href="#">
						<i class="fas fa-user"></i>
						<span class="sidebar-text">Announcement</span>
					</a>
				</li>

				<li>
					<a href="#">
						<i class="fas fa-pager"></i>
						<span class="sidebar-text">Blog</span>
					</a>
				</li>
			</ul>
			<ul class="side-menu bottom">
				<li>
					<a href="#">
						<i class="fas fa-cogs"></i>
						<span class="sidebar-text">Settings</span>
					</a>
				</li>
				<li>
					<a href="#" class="logout">
						<i class="fas fa-sign-out-alt"></i>
						<span class="sidebar-text">Logout</span>
					</a>
				</li>
			</ul>
		</section>


		<section class="content">
			<nav>
				<form class="form-main" action="#">
					<div class="form-input-container">
						<main class="input-main">
							<input class="nav-input" type="search" placeholder="Search..." />
							<button class="modal-close-btn">
								<i class="fas fa-xmark"></i>
							</button>
						</main>

						<main class="modal-links-section">
							<h1 class="modal-header">Quick Links</h1>
							<ul class="modal-links">
								<li><a href="#">My Store <br> <span class="full-link">/apps/store</span> </a></li>
								<li><a href="#">My Store <br> <span class="full-link">/apps/store</span> </a></li>
								<li><a href="#">My Store <br> <span class="full-link">/apps/store</span> </a></li>
								<li><a href="#">My Store <br> <span class="full-link">/apps/store</span> </a></li>
								<li><a href="#">My Store <br> <span class="full-link">/apps/store</span> </a></li>
								<li><a href="#">My Store <br> <span class="full-link">/apps/store</span> </a></li>
								<li><a href="#">My Store <br> <span class="full-link">/apps/store</span> </a></li>
								<li><a href="#">My Store <br> <span class="full-link">/apps/store</span></a></li>
								<li><a href="#">My Store <br> <span class="full-link">/apps/store</span> </a></li>
								<li><a href="#">My Store <br> <span class="full-link">/apps/store</span> </a></li>
								<li><a href="#">My Store <br> <span class="full-link">/apps/store</span> </a></li>
								<li><a href="#">My Store <br> <span class="full-link">/apps/store</span></a></li>
							</ul>
						</main>
					</div>


				</form>
				<span class="nav-left">
					<button class="toggle-btn"><i class="fas fa-bars"></i></button>
					<button type="submit" class="nav-search-btn">
						<i class="fas fa-search"></i>
					</button>

					<ul class="nav-links">
						<li><a href="">Home</a></li>
						<li><a href="">Email</a></li>
						<li><a href="">Calendar</a></li>
						
					</ul>
				</span>
				<span class="nav-right">
					<input type="checkbox" id="dark-mode" hidden />
					<label for="dark-mode" class="dark-mode"></label>
					<a href="#" class="notification">
						<i class="fas fa-bell"></i>
						<span class="num">4</span>
					</a>
					<a href="#" class="profile">
						<img src="https://cdn.pixabay.com/photo/2019/08/11/18/59/icon-4399701_1280.png" />
					</a>
				</span>
			</nav>









			<!-- PART 2 -->
			<div class="container">
				<main class="center-container">
					<div class="info-cards-container">
						<main class="card">
							<i class="fas fa-calendar-check"></i>
							<span class="text">
								<h3 class="info-number">1,930</h3>
								<p class="info-type">Teachers</p>
							</span>
						</main>
						<main class="card">
							<i class="fas fa-users"></i>
							<span class="text">
								<h3 class="info-number">934</h3>
								<p class="info-type">Students</p>
							</span>
						</main>
						<main class="card">
							<i class="fas fa-sort-numeric-up"></i>

							<span class="text">
								<h3 class="info-number">3,243</h3>
								<p class="info-type">Result Count</p>
							</span>
						</main>
					</div>

					<div class="content-container">
						<div class="order-half">
							<div class="chart-container">
								<span>
									<h3 class="card-head-text">User Growth</h3>
									<p class="card-description">Yearly Comparison</p>
								</span>
								<section id="bar-chart"></section>
							</div>
						</div>

						<div class="order">
							<span class="card-header">
								<span>
									<h3 class="card-head-text">New Students</h3>
									<p class="card-description">All Terms</p>
								</span>
								<span class="card-icon-container">
									<i class="fas fa-search"></i>
									<i class="fas fa-filter"></i>
								</span>
							</span>
							<table>
								<thead>
									<tr>
										<th>User</th>
										<th>Order Date</th>
										<th>Status</th>
										<th>Price</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>
											<img src="img/user-3.jpg" />
											<p>Steve jacobs</p>
										</td>
										<td>01-10-2021</td>
										<td><span class="status pending">pending</span></td>
										<td><span>$3.9K</span></td>
									</tr>
									<tr>
										<td>
											<img src="img/user-2.jpg" />
											<p>Steve jacobs</p>
										</td>
										<td>01-10-2021</td>
										<td><span class="status completed">Completed</span></td>
										<td><span>$3.9K</span></td>
									</tr>
									<tr>
										<td>
											<img src="img/user-4.jpg" />
											<p>Steve jacobs</p>
										</td>
										<td>01-10-2021</td>
										<td><span class="status process">Process</span></td>
										<td><span>$3.9K</span></td>
									</tr>
								</tbody>
							</table>
						</div>


						<!-- PART 3 -->
						<div class="order-half">
							<span>
								<h3 class="card-head-text">Recent Transactions</h3>
								<p class="card-description">Projects Where development Work is on completion</p>
							</span>
							<div class="transaction">
								<img class="transaction-img" src="img/user-1.jpg" alt="">

								<div class="transaction-details">

									<span>
										<h3 class="transaction-name">Sarah </h3>
										<p class="transaction-type">App improvement</p>
									</span>


									<div class="progress-container">
										<span class="rating-amount">
											<h3 class="transaction-amount">$45.234</h3>
											<i class="icon-green fas fa-arrow-up"></i>
										</span>
										<p class="transaction-date">12 Jan 2020</p>
									</div>
								</div>
							</div>

							<div class="transaction">
								<img class="transaction-img" src="img/user-2.jpg" alt="">

								<div class="transaction-details">

									<span>
										<h3 class="transaction-name">Ryan </h3>
										<p class="transaction-type">Web design</p>
									</span>


									<div class="progress-container">
										<span class="rating-amount">
											<h3 class="transaction-amount">$35.234</h3>
											<i class="icon-red fas fa-arrow-down"></i>
										</span>
										<p class="transaction-date">12 Jan 2020</p>
									</div>
								</div>
							</div>

							<div class="transaction">
								<img class="transaction-img" src="img/user-3.jpg" alt="">

								<div class="transaction-details">

									<span>
										<h3 class="transaction-name">Kate</h3>
										<p class="transaction-type">Milestone </p>
									</span>


									<div class="progress-container">
										<span class="rating-amount">
											<h3 class="transaction-amount">$245.234</h3>
											<i class="icon-green fas fa-arrow-up"></i>
										</span>
										<p class="transaction-date">12 Jan 2020</p>
									</div>
								</div>
							</div>

							<div class="transaction">
								<img class="transaction-img" src="img/user-4.jpg" alt="">

								<div class="transaction-details">

									<span>
										<h3 class="transaction-name">Jane </h3>
										<p class="transaction-type">Sales executive

										</p>
									</span>


									<div class="progress-container">
										<span class="rating-amount">
											<h3 class="transaction-amount">$15.234</h3>
											<i class="icon-red fas fa-arrow-down"></i>
										</span>
										<p class="transaction-date">12 Jan 2020</p>
									</div>
								</div>
							</div>

							<div class="transaction">
								<img class="transaction-img" src="img/user-5.jpg" alt="">

								<div class="transaction-details">

									<span>
										<h3 class="transaction-name">Mike </h3>
										<p class="transaction-type">App improvement</p>
									</span>


									<div class="progress-container">
										<span class="rating-amount">
											<h3 class="transaction-amount">$105.234</h3>
											<i class="icon-red fas fa-arrow-down"></i>
										</span>
										<p class="transaction-date">12 Jan 2020</p>
									</div>
								</div>
							</div>


						</div>

						<div class="order">
							<div class="card-header">
								<span>
									<h3 class="card-head-text">Project Review</h3>
									<p class="card-description">Project Progress</p>
								</span>
								<span class="card-icon-container">
									<i class="fas fa-search"></i>
									<i class="fas fa-filter"></i>
								</span>
							</div>
							<main class="records-container">

								<div class="record">
									<h4 class="record-type">Total Revenue</h4>
									<p class="record-description">Previous month vs this months</p>
									<h3 class="record-amount">$5,900.00</h3>

									<div class="record-icon-container">
										<span class="record-details">
											<p class="icon-green">55%</p>
											<p class="p-estimate-rating">Higher</p>
										</span>
										<i class='record-icon fas fa-chart-line'></i>
									</div>

								</div>

								<div class="record">
									<h4 class="record-type">New Employees</h4>
									<p class="record-description">Employees joined this months </p>
									<h3 class="record-amount">15</h3>

									<div class="record-icon-container">
										<span class="record-details">
											<p class="icon-green">5%</p>
											<p class="p-estimate-rating">Increases</p>
										</span>
										<i class='record-icon fas fa-user'></i>
									</div>

								</div>

								<div class="record">
									<h4 class="record-type">Total Expenses</h4>
									<p class="record-description">Previous month vs this months</p>
									<h3 class="record-amount">$15,900.00</h3>

									<div class="record-icon-container">
										<span class="record-details">
											<p class="icon-red">25%</p>
											<p class="p-estimate-rating">Decrease</p>
										</span>
										<i class='record-icon fas fa-dollar-sign'></i>
									</div>

								</div>

								<div class="record">
									<h4 class="record-type">Project Progress</h4>
									<p class="record-description">Previous month vs this months</p>
									<h3 class="record-amount">$5,900.00</h3>

									<div class="record-icon-container">
										<span class="record-details">
											<p class="icon-green">85%</p>
											<p class="p-estimate-rating">Increase</p>
										</span>
										<i class='record-icon fas fa-dollar-sign'></i>
									</div>

								</div>
							</main>
						</div>

						<!-- PART 4 -->
						<div class="order">
							<div class="card-header">
								<span>
									<h3 class="card-head-text">Top Perfomers</h3>
									<p class="card-description">Best Employees</p>
								</span>
								<span class="card-icon-container">
									<i class="fas fa-search"></i>
									<i class="fas fa-filter"></i>
								</span>
							</div>
							<table>
								<thead>
									<tr>
										<th>Assigned</th>
										<th>Project</th>
										<th>Prority</th>
										<th>Budget</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>
											<img src="img/user-1.jpg" />
											<span class="employee-details">
												<p class="employee-name">Steve jacobs</p>
												<p class="employee-job">Mobile Developer</p>
											</span>
										</td>
										<td class="project-name">Web Design</td>
										<td><span class="status completed">Completed</span></td>
										<td><span class="table-number">$9K</span></td>
									</tr>
									<tr>
										<td>
											<img src="img/user-2.jpg" />
											<span class="employee-details">
												<p class="employee-name">Steve jacobs</p>
												<p class="employee-job">Web Designer</p>
											</span>
										</td>
										<td class="project-name">Photo Editing</td>
										<td><span class="status pending">Pending</span></td>
										<td><span class="table-number">$10.9K</span></td>
									</tr>
									<tr>
										<td>
											<img src="img/user-3.jpg" />
											<span class="employee-details">
												<p class="employee-name">Steve jacobs</p>
												<p class="employee-job">Data Analyst</p>
											</span>
										</td>
										<td class="project-name">Graphic Design</td>
										<td><span class="status process">Process</span></td>
										<td><span class="table-number">$3.9K</span></td>
									</tr>

									<tr>
										<td>
											<img src="img/user-4.jpg" />
											<span class="employee-details">
												<p class="employee-name">Steve jacobs</p>
												<p class="employee-job">UI/UX Designer</p>
											</span>
										</td>
										<td class="project-name">Frontend Design</td>
										<td><span class="status process">Process</span></td>
										<td><span class="table-number">$3.9K</span></td>
									</tr>

									<tr>
										<td>
											<img src="img/user-5.jpg" />
											<span class="employee-details">
												<p class="employee-name">Steve jacobs</p>
												<p class="employee-job">Web Designer</p>
											</span>
										</td>
										<td class="project-name">Material Pro</td>
										<td><span class="status pending">pending</span></td>
										<td><span class="table-number">$3.9K</span></td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</main>
			</div>
		</section>
	</main>


	<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
	<script>
	    // Dark Mode Toggle
// to enable or disable dark mode based on the checkbox state.
const darkMode = document.getElementById("dark-mode");
darkMode.addEventListener("change", function (event) {
  event.stopPropagation();
  if (this.checked) {
    document.body.classList.add("dark");
  } else {
    document.body.classList.remove("dark");
  }
});

// Sidebar Active Menu Highlight
// Highlights the active menu item in the sidebar by adding the "active" class to the clicked item
// and removing the class from all others.
const SideMenu = document.querySelectorAll(".sidebar .side-menu.top li a");
SideMenu.forEach((item) => {
  const li = item.parentElement;
  item.addEventListener("click", function () {
    SideMenu.forEach((i) => {
      i.parentElement.classList.remove("active");
    });
    li.classList.add("active");
  });
});

// Modal Open/Close Handling
// Handles the opening and closing of a modal. Disables body scrolling when the modal is open
// and closes the modal when clicking outside it or on the close button.
const formContainer = document.querySelector(".form-main");
const inputContainer = document.querySelector(".form-input-container");
const searchBtn = document.querySelector(".nav-search-btn");
const modalCloseBtn = document.querySelector(".modal-close-btn");

searchBtn.addEventListener("click", () => {
  formDisplay();
  console.log("Modal opened");
  document.body.style.overflowY = "hidden";
});

// Opens the modal by adding the "show-form" class to the form container.
function formDisplay() {
  formContainer.classList.add("show-form");
}

modalCloseBtn.addEventListener("click", (event) => {
  event.stopPropagation();
  if (formContainer.classList.contains("show-form")) {
    closeModal();
    console.log("Modal closed via close button");
  }
});

// Closes the modal by removing the "show-form" class and restoring body scrolling.
function closeModal() {
  formContainer.classList.remove("show-form");
  document.body.style.overflowY = "scroll";
}

document.addEventListener("click", (event) => {
  if (
    formContainer.classList.contains("show-form") &&
    !inputContainer.contains(event.target) &&
    !searchBtn.contains(event.target)
  ) {
    closeModal();
    console.log("Modal closed by clicking outside");
  }
});

// Prevents event propagation when clicking inside the modal input container.
inputContainer.addEventListener("click", (event) => {
  event.stopPropagation();
});

// Sidebar Toggle and Shadow Overlay
// Toggles the sidebar visibility, adds/removes a shadow overlay, and adjusts text visibility.
const toggleBtn = document.querySelector(".toggle-btn");
const closeBtn = document.querySelector(".close-btn");
const sidebar = document.querySelector(".sidebar");
const shadowOverlay = document.querySelector(".shadow-overlay");
const sidebarText = document.querySelectorAll(".sidebar-text");

// Prevents event propagation when clicking inside the sidebar.
sidebar.addEventListener("click", function (event) {
  event.stopPropagation();
});

// Toggles the sidebar and shadow overlay, and adjusts text visibility on toggle button click.
toggleBtn.addEventListener("click", function (event) {
  event.stopPropagation();
  openSidebar();
  hideText();
});

// Opens the sidebar by toggling the "hide" class and adding the "show-shadow" class.
function openSidebar() {
  sidebar.classList.toggle("hide");
  shadowOverlay.classList.add("show-shadow");
  document.body.style.overflowY = "hidden";
  toggleBtn.classList.toggle("rotate");
  if (window.innerWidth < 1300) {
    window.addEventListener("click", function () {
      closeSidebar();
    });
  } else {
    document.body.style.overflowY = "scroll";
  }
}

// Hides or shows the text inside the sidebar based on the sidebar's state and screen size.
function hideText() {
  if (window.innerWidth > 1300) {
    sidebarText.forEach((textElement) => {
      if (sidebar.classList.contains("hide")) {
        textElement.classList.add("hide-text");
      } else {
        textElement.classList.remove("hide-text");
      }
    });
  }
}

// Adjusts text visibility inside the sidebar on screen resize.
function enableTextOnResize() {
  if (!sidebar.classList.contains("hide")) {
    sidebarText.forEach((textElement) => {
      textElement.classList.remove("hide-text");
    });
  } else {
    sidebarText.forEach((textElement) => {
      textElement.classList.add("hide-text");
    });
  }
}

// Ensures text is always visible in the sidebar for smaller screens.
function disableHideText() {
  if (window.innerWidth < 1300) {
    sidebarText.forEach((textElement) => {
      textElement.classList.remove("hide-text");
    });
  }
}

// Closes the sidebar by adding the "hide" class and removing the shadow overlay.
function closeSidebar() {
  sidebar.classList.add("hide");
  document.body.style.overflowY = "scroll";
  shadowOverlay.classList.remove("show-shadow");
}

// Closes the sidebar when the close button is clicked.
closeBtn.addEventListener("click", function (event) {
  closeSidebar();
});

// Automatically closes or opens the sidebar based on screen size.
function sidebarAutoClose() {
  if (window.innerWidth < 1300) {
    sidebar.classList.add("hide");
    shadowOverlay.classList.remove("show-shadow");
  } else {
    sidebar.classList.remove("hide");
  }
}

// Initializes sidebar state on page load.
window.addEventListener("DOMContentLoaded", () => {
  sidebarAutoClose();
});

// Adjusts sidebar and text visibility on screen resize.
window.addEventListener("resize", () => {
  sidebarAutoClose();
  enableTextOnResize();
});


const colorPrimary = getComputedStyle(document.documentElement)
  .getPropertyValue("--color-primary")
  .trim();

const colorDefault = getComputedStyle(document.documentElement)
  .getPropertyValue("--color-default")
  .trim();

const colorLabel = getComputedStyle(document.documentElement)
  .getPropertyValue("--color-label")
  .trim();

const fontFamily = getComputedStyle(document.documentElement)
  .getPropertyValue("--font-family")
  .trim();

const defaultOptions = {
  chart: {
    toolbar: {
      show: false,
    },
    selection: {
      enabled: false,
    },
    zoom: {
      enabled: false,
    },
    width: "100%",
    height: 220,
    offsetY: 8,
  },
  stroke: {
    lineCap: "round",
  },
  dataLabels: {
    enabled: false,
  },
  legend: {
    show: false,
  },
  states: {
    hover: {
      filter: {
        type: "none",
      },
    },
  },
};

const barOptions = {
  ...defaultOptions,
  chart: {
    ...defaultOptions.chart,
    type: "bar",
  },
  tooltip: {
    enabled: true,
    fillSeriesColor: true,
    style: {
      fontFamily: fontFamily,
    },
    y: {
      formatter: (value) => {
        return `${value}K`;
      },
    },
  },
  series: [
    {
      name: "2024",
      data: [30, 50, 70, 90, 30, 50],
    },
    {
      name: "2023",
      data: [40, 20, 60, 80, 40, 20],
    },
  ],
  colors: [colorPrimary, colorDefault],
  stroke: { show: true },
  grid: {
    borderColor: "hsla(0, 0.00%, 65.90%, 0.53)",
    padding: { left: 0, right: 0, top: -16, bottom: -8 },
  },
  plotOptions: {
    bar: {
      horizontal: false,
      columnWidth: "15px",
      borderRadius: 4,
    },
  },
  yaxis: {
    show: true,
  },
  xaxis: {
    labels: {
      floating: false,
      show: true,
      style: {
        fontFamily: fontFamily,
        colors: colorLabel,
      },
    },
    axisBorder: {
      show: false,
    },
    axisTicks: {
      show: false,
    },
    crosshairs: {
      show: true,
    },
    categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],
  },
};

const barChart = new ApexCharts(
  document.querySelector("#bar-chart"),
  barOptions
);

barChart.render();

	</script>
	<script src="script.js"></script>
</body>

</html><?php /**PATH /home/apexgnoa/plus.apexjets.org/resources/views/dash.blade.php ENDPATH**/ ?>