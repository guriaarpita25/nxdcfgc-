<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<title><?php bloginfo('name'); ?></title>

	<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/remixicon.css">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<div class="min-h-screen bg-gray-200/30">

<header id="header" class="header sticky top-0 left-0 right-0 z-20 transition-all duration-300 
bg-linear-to-r bg-[#0d502d]">
			<nav class="nav-header">
				<div class="container mx-auto px-4">
					<div class="nav-row flex items-center justify-between">
						<div class="nav-logo py-2">
							<a href="<?php echo home_url(); ?>" class="custom-logo-link">
								<img src="<?php echo get_template_directory_uri(); ?>/assets/images/Logo3.png" alt="Logo" width="160" class="scale-100">
							</a>

						</div>
						<div id="nav-menu-container" class="menu-container">
							<ul class="nav-menu ">
								<li><a href="#">Services</a></li>
								<li><a href="#">How It Works</a></li>
								<!-- <li><a href="#">Contact</a></li> -->
							</ul>
						</div>
						<div class="flex items-center max-md:gap-3">
							<a href="tel:9452709015" class="flex items-center md:gap-2 gap-1 text-gray-800 group rounded-md md:mr-3">
								<div class="md:w-10 md:h-10 rounded-full flex items-center justify-center md:text-primary-500 text-white md:bg-white md:group-hover:bg-primary-50 transition-colors text-xl">
									<!-- <img src="../big-waste/assets/images/telephone1.png" alt="" class="w-5 h-5 "> -->
									 <i class="ri-phone-line"></i>
								</div>
								<div class="text-left max-md:hidden">
									<span class="font-bold text-white -mb-4.5  ">945-270-9015</span>
								</div>
							</a>
							<a href="https://www.facebook.com/bigwastemanagement" target="_blank" class="flex items-center md:gap-2 gap-1 text-gray-800 group rounded-md">
								<div class="md:w-10 md:h-10 rounded-full flex items-center justify-center text-white hover:text-orange-500 transition-colors text-xl">
									<i class="ri-google-fill"></i>
								</div>
							</a>
							<a href="https://www.facebook.com/bigwastemanagement" target="_blank" class="flex items-center md:gap-2 gap-1 text-gray-800 group rounded-md">
								<div class="md:w-10 md:h-10 rounded-full flex items-center justify-center text-white hover:text-orange-500 transition-colors text-xl">
									<i class="ri-facebook-fill"></i>
								</div>
							</a>
							<a href="https://www.instagram.com/bigwastemanagement/" target="_blank" class="flex items-center md:gap-2 gap-1 text-gray-800 group rounded-md">
								<div class="md:w-10 md:h-10 rounded-full flex items-center justify-center text-white hover:text-orange-500 transition-colors text-xl">
									<i class="ri-instagram-line"></i>
								</div>
							</a>
							<a href="https://wa.me/9452709015" target="_blank" class="flex items-center md:gap-2 gap-1 text-gray-800 group rounded-md">
								<div class="md:w-10 md:h-10 rounded-full flex items-center justify-center text-white hover:text-orange-500 transition-colors text-xl">
									<i class="ri-whatsapp-line"></i>
								</div>
							</a>
						</div>
					</div>
				</div>
			</nav>
		</header>
