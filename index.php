<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LEO LOGICS SERVICES | A Global Supply Chain Company</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2563eb', // Blue-600
                        secondary: '#1e40af', // Blue-800
                        accent: '#f59e0b', // Amber-500
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { font-family: 'Inter', sans-serif; }
        .fade-in { opacity: 0; transform: translateY(20px); transition: opacity 0.6s ease-out, transform 0.6s ease-out; }
        .fade-in.appear { opacity: 1; transform: translateY(0); }
        #mobile-menu { transition: max-height 0.3s ease-in-out, opacity 0.3s ease-in-out; max-height: 0; opacity: 0; overflow: hidden; }
        #mobile-menu.open { max-height: 350px; opacity: 1; }
        @keyframes scroll { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
        .logo-slider { overflow: hidden; white-space: nowrap; position: relative; background: white; padding: 2rem 0; border-top: 1px solid #f3f4f6; }
        .logo-slider::before, .logo-slider::after { content: ""; position: absolute; top: 0; width: 150px; height: 100%; z-index: 2; }
        .logo-slider::before { left: 0; background: linear-gradient(to right, white 0%, transparent 100%); }
        .logo-slider::after { right: 0; background: linear-gradient(to left, white 0%, transparent 100%); }
        .logo-track { display: inline-flex; width: max-content; animation: scroll 40s linear infinite; }
        .logo-track:hover { animation-play-state: paused; }
        .logo-item { display: inline-flex; align-items: center; justify-content: center; padding: 0 3rem; filter: grayscale(100%) opacity(70%); transition: all 0.3s ease; cursor: pointer; }
        .logo-item:hover { filter: grayscale(0%) opacity(100%); transform: scale(1.05); }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased flex flex-col min-h-screen">

    <nav class="fixed w-full z-50 bg-white/95 backdrop-blur-md shadow-sm transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between py-4 md:py-6 items-center">
                <div class="flex-shrink-0 flex items-center">
                    <a href="#" class="flex items-center">
                        <img src="./image.png" alt="LEO LOGICS SERVICES Logo" class="h-28 md:h-36 lg:h-40 w-auto object-contain">
                    </a>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#about" class="text-gray-600 hover:text-primary transition-colors font-medium">About Us</a>
                    <a href="#divisions" class="text-gray-600 hover:text-primary transition-colors font-medium">Divisions</a>
                    <a href="#contact" class="bg-primary hover:bg-secondary text-white px-6 py-2.5 rounded-full font-medium transition-colors shadow-md hover:shadow-lg">Inquire Now</a>
                </div>
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="text-gray-600 hover:text-primary focus:outline-none p-2">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <div id="mobile-menu" class="md:hidden bg-white border-t border-gray-100">
            <div class="px-4 pt-2 pb-4 space-y-1 shadow-inner">
                <a href="#about" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:text-primary hover:bg-blue-50">About Us</a>
                <a href="#divisions" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:text-primary hover:bg-blue-50">Divisions</a>
                <a href="#contact" class="block mt-4 px-3 py-3 text-center rounded-md text-base font-medium bg-primary text-white hover:bg-secondary">Inquire Now</a>
            </div>
        </div>
    </nav>

    <main class="flex-grow pt-36 md:pt-48">
        <section id="home" class="relative bg-slate-50 overflow-hidden min-h-[85vh] flex items-center">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full py-16">
                <div class="lg:w-2/3 xl:w-3/5 fade-in">
                    <h1 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold text-gray-900 tracking-tight mb-6 leading-[1.1]">
                        Delivering <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-blue-500">Excellence</span> Across Industries.
                    </h1>
                    <p class="text-lg sm:text-xl text-gray-700 mb-10 leading-relaxed font-medium max-w-2xl">
                        LEO LOGICS SERVICES is a leading supply chain company based in India. We specialize in sourcing and exporting premium goods across mining, agriculture, electrical, and chemical sectors.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#divisions" class="bg-primary hover:bg-secondary text-white px-8 py-4 rounded-lg font-bold text-lg transition-all shadow-lg hover:shadow-xl text-center">Explore Products</a>
                        <a href="#contact" class="bg-white hover:bg-gray-50 border-2 border-gray-200 text-gray-800 px-8 py-4 rounded-lg font-bold text-lg transition-all text-center">Contact Us</a>
                    </div>
                </div>
            </div>
        </section>

        <section id="about" class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <div class="fade-in">
                        <h2 class="text-primary font-bold tracking-wide uppercase text-sm mb-2">Introduction</h2>
                        <h3 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-6">Connecting Industries, Delivering Excellence</h3>
                        <p class="text-gray-600 text-lg mb-6 leading-relaxed">
                            LEO LOGICS SERVICES, a leading supply chain company based in India, is renowned for its expertise in delivering high-quality products and services to both domestic and international clientele. With a commitment to excellence, innovation, and customer satisfaction, we specialize in sourcing and exporting premium goods while maintaining competitive rates.
                        </p>
                        <div class="bg-blue-50 p-6 rounded-xl border-l-4 border-primary">
                            <h4 class="font-bold text-gray-900 mb-2">Our Mission</h4>
                            <p class="text-gray-700 italic">"To deliver high-quality products and services that exceed customer expectations, powered by integrity, efficiency, and a passion for excellence."</p>
                        </div>
                    </div>

                    <div class="fade-in">
                        <h3 class="text-2xl font-bold text-gray-900 mb-8">Why Choose LEO LOGICS SERVICES?</h3>
                        <div class="space-y-6">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-primary mt-1"><i class="fas fa-star"></i></div>
                                <div class="ml-4">
                                    <h4 class="text-lg font-bold text-gray-900">Unmatched Expertise</h4>
                                    <p class="text-gray-600">With years of experience, we bring deep industry knowledge and technical proficiency to every project.</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-primary mt-1"><i class="fas fa-globe"></i></div>
                                <div class="ml-4">
                                    <h4 class="text-lg font-bold text-gray-900">Global Network</h4>
                                    <p class="text-gray-600">Our extensive network enables us to source and deliver products to clients worldwide.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="divisions" class="py-24 bg-gray-50 border-t border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16 fade-in">
                    <h2 class="text-primary font-bold tracking-wide uppercase text-sm mb-2">Our Divisions</h2>
                    <h3 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-4">Comprehensive Product Offerings</h3>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div class="relative rounded-2xl overflow-hidden shadow-lg bg-white border border-gray-100 min-h-[450px] fade-in">
                        <div class="h-48 relative overflow-hidden">
                            <img src="./istockphoto-474445139-612x612-1.jpg" onerror="this.src='https://masterjet.com.eg/en/wp-content/uploads/2022/10/istockphoto-474445139-612x612-1.jpg.webp'" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 to-transparent opacity-80"></div>
                            <div class="absolute bottom-4 left-6 flex items-center gap-3">
                                <div class="w-10 h-10 bg-primary text-white rounded-lg flex items-center justify-center text-xl"><i class="fas fa-industry"></i></div>
                                <h4 class="text-2xl font-bold text-white">Mining Machinery & Spares</h4>
                            </div>
                        </div>
                        <div class="p-6">
                            <ul class="space-y-2 text-gray-700">
                                <li><i class="fas fa-check text-primary mr-2 text-sm"></i> Excavators</li>
                                <li><i class="fas fa-check text-primary mr-2 text-sm"></i> Wheel loader</li>
                                <li><i class="fas fa-check text-primary mr-2 text-sm"></i> Drilling Rods & Bits</li>
                            </ul>
                        </div>
                    </div>

                    <div class="relative rounded-2xl overflow-hidden shadow-lg bg-white border border-gray-100 min-h-[450px] fade-in">
                        <div class="h-48 relative overflow-hidden">
                            <img src="./7d14e23916be221d4848eeaf770eef26.jpg" onerror="this.src='https://i.pinimg.com/736x/7d/14/e2/7d14e23916be221d4848eeaf770eef26.jpg'" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 to-transparent opacity-80"></div>
                            <div class="absolute bottom-4 left-6 flex items-center gap-3">
                                <div class="w-10 h-10 bg-primary text-white rounded-lg flex items-center justify-center text-xl"><i class="fas fa-bolt"></i></div>
                                <h4 class="text-2xl font-bold text-white">Electrical Cables & Transformers</h4>
                            </div>
                        </div>
                        <div class="p-6">
                            <ul class="space-y-2 text-gray-700">
                                <li><i class="fas fa-check text-primary mr-2 text-sm"></i> Electrical cable HT & LT</li>
                                <li><i class="fas fa-check text-primary mr-2 text-sm"></i> Transformers</li>
                            </ul>
                        </div>
                    </div>

                    <div class="relative rounded-2xl overflow-hidden shadow-lg bg-white border border-gray-100 min-h-[450px] fade-in">
                        <div class="h-48 relative overflow-hidden">
                            <img src="./30b224903551fd0c79adf32c76613722.jpg" onerror="this.src='https://i.pinimg.com/736x/30/b2/24/30b224903551fd0c79adf32c76613722.jpg'" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 to-transparent opacity-80"></div>
                            <div class="absolute bottom-4 left-6 flex items-center gap-3">
                                <div class="w-10 h-10 bg-primary text-white rounded-lg flex items-center justify-center text-xl"><i class="fas fa-seedling"></i></div>
                                <h4 class="text-2xl font-bold text-white">Agriculture Produces</h4>
                            </div>
                        </div>
                        <div class="p-6">
                            <ul class="space-y-2 text-gray-700">
                                <li><i class="fas fa-check text-primary mr-2 text-sm"></i> Basmati Rice</li>
                                <li><i class="fas fa-check text-primary mr-2 text-sm"></i> Fresh Onions</li>
                            </ul>
                        </div>
                    </div>

                    <div class="relative rounded-2xl overflow-hidden shadow-lg bg-white border border-gray-100 min-h-[450px] fade-in">
                        <div class="h-48 relative overflow-hidden">
                            <img src="./cee8876033b88c916bb4391f14a68826.jpg" onerror="this.src='https://i.pinimg.com/736x/ce/e8/87/cee8876033b88c916bb4391f14a68826.jpg'" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 to-transparent opacity-80"></div>
                            <div class="absolute bottom-4 left-6 flex items-center gap-3">
                                <div class="w-10 h-10 bg-primary text-white rounded-lg flex items-center justify-center text-xl"><i class="fas fa-flask"></i></div>
                                <h4 class="text-2xl font-bold text-white">Chemicals & Lubricants</h4>
                            </div>
                        </div>
                        <div class="p-6">
                            <ul class="space-y-2 text-gray-700">
                                <li><i class="fas fa-check text-primary mr-2 text-sm"></i> Flocculants and polymers</li>
                                <li><i class="fas fa-check text-primary mr-2 text-sm"></i> Transformer Oil</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="contact" class="py-24 bg-gray-900 text-white relative overflow-hidden">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-12 bg-white/5 backdrop-blur-lg rounded-3xl p-8 lg:p-12 border border-white/10 shadow-2xl">
                    <div class="md:col-span-2 flex flex-col justify-between">
                        <div>
                            <h3 class="text-3xl font-bold mb-4">Send an Inquiry</h3>
                            <p class="text-gray-400 mb-10">Let us know what products you're interested in. Our global supply chain experts will get back to you with a customized solution.</p>
                            <div class="space-y-8">
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 bg-primary/20 text-blue-400 rounded-full flex items-center justify-center text-xl"><i class="fas fa-map-marker-alt"></i></div>
                                    <div>
                                        <h5 class="font-bold text-white mb-1">Headquarters</h5>
                                        <p class="text-gray-400">Bajirao Road undri<br>Pune MH India 411060</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 bg-primary/20 text-blue-400 rounded-full flex items-center justify-center text-xl"><i class="fas fa-envelope"></i></div>
                                    <div>
                                        <h5 class="font-bold text-white mb-1">Email Address</h5>
                                        <a href="mailto:kawaljeet@leologics.com" class="text-blue-400 hover:text-white">kawaljeet@leologics.com</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-3 bg-white p-8 rounded-2xl text-gray-800 shadow-lg">
                        <form id="inquiry-form" class="space-y-5">
                            <div>
                                <label for="name" class="block text-sm font-bold text-gray-700 mb-1">Name</label>
                                <input type="text" id="name" name="name" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary outline-none" placeholder="Your full name" required>
                            </div>
                            <div>
                                <label for="designation" class="block text-sm font-bold text-gray-700 mb-1">Designation</label>
                                <input type="text" id="designation" name="designation" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary outline-none" placeholder="E.g. Procurement Manager" required>
                            </div>
                            <div>
                                <label for="product-type" class="block text-sm font-bold text-gray-700 mb-1">Type of Product Selection</label>
                                <div class="relative">
                                    <select id="product-type" name="product-type" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg appearance-none focus:ring-2 focus:ring-primary focus:border-primary outline-none cursor-pointer" required>
                                        <option value="" disabled selected>Select a division...</option>
                                        <option value="mining">Mining Machinery & Spares</option>
                                        <option value="electrical">Electrical Cables and transformers</option>
                                        <option value="agriculture">Agriculture Produces</option>
                                        <option value="chemicals">Chemicals and Lubricants</option>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500"><i class="fas fa-chevron-down text-sm"></i></div>
                                </div>
                            </div>
                            <div>
                                <label for="details" class="block text-sm font-bold text-gray-700 mb-1">Details</label>
                                <textarea id="details" name="details" rows="4" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary outline-none resize-none" placeholder="Specify sub-products or exact requirements..." required></textarea>
                            </div>

                            <button type="submit" id="submit-btn" class="w-full bg-primary hover:bg-secondary text-white font-bold py-4 px-6 rounded-lg transition-all shadow-md flex items-center justify-center gap-2">
                                <span>Send Inquiry</span>
                                <i class="fas fa-paper-plane"></i>
                            </button>
                            
                            <div id="form-feedback" class="hidden text-center mt-4 p-3 rounded-lg font-medium"></div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <div class="logo-slider">
            <div class="logo-track">
                <div class="logo-item"><span class="text-3xl font-black text-red-600 tracking-tighter">SANY</span></div>
                <div class="logo-item"><span class="text-3xl font-black text-blue-800 tracking-tighter">KOMATSU</span></div>
                <div class="logo-item"><div class="bg-yellow-400 px-4 py-1.5 rounded shadow-sm text-3xl font-black text-black tracking-tighter">CAT</div></div>
                <div class="logo-item"><span class="text-3xl font-black text-blue-900">SKF</span></div>
                <div class="logo-item"><span class="text-3xl font-bold text-blue-800">TATA</span></div>
                <div class="logo-item"><span class="text-3xl font-black text-red-700 tracking-tighter">KEI</span></div>
                <div class="logo-item"><span class="text-3xl font-bold text-[#005bab] tracking-widest">BAJAJ</span></div>
                
                <div class="logo-item"><span class="text-3xl font-black text-red-600 tracking-tighter">SANY</span></div>
                <div class="logo-item"><span class="text-3xl font-black text-blue-800 tracking-tighter">KOMATSU</span></div>
                <div class="logo-item"><div class="bg-yellow-400 px-4 py-1.5 rounded shadow-sm text-3xl font-black text-black tracking-tighter">CAT</div></div>
                <div class="logo-item"><span class="text-3xl font-black text-blue-900">SKF</span></div>
                <div class="logo-item"><span class="text-3xl font-bold text-blue-800">TATA</span></div>
                <div class="logo-item"><span class="text-3xl font-black text-red-700 tracking-tighter">KEI</span></div>
                <div class="logo-item"><span class="text-3xl font-bold text-[#005bab] tracking-widest">BAJAJ</span></div>
            </div>
        </div>
    </main>

    <footer class="bg-gray-950 text-gray-400 py-12 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <img src="./dashbord.jpg" class="h-20 w-auto bg-white p-2 rounded-xl">
            <p class="text-sm text-center">"Connecting Industries, Delivering Excellence - Your Partner in Global Supply Chains."</p>
            <p class="text-xs">&copy; 2026 LEO LOGICS SERVICES. All rights reserved.</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Mobile Menu Configuration
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            const icon = btn.querySelector('i');

            btn.addEventListener('click', () => {
                menu.classList.toggle('open');
                icon.classList.toggle('fa-bars');
                icon.classList.toggle('fa-times');
            });

            // Intersection Fade-in Animation Observer
            const faders = document.querySelectorAll('.fade-in');
            const appearOnScroll = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('appear');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });
            faders.forEach(fader => appearOnScroll.observe(fader));

            // Server-Side Operational AJAX Form Submission
            const form = document.getElementById('inquiry-form');
            const feedback = document.getElementById('form-feedback');
            const submitBtn = document.getElementById('submit-btn');

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Show interactive loading state
                const originalBtnContent = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Processing Inquiry...';
                submitBtn.disabled = true;

                // Capture form fields data safely
                const formData = new FormData(this);

                // Asynchronous request straight to our PHP mailer route
                fetch('send-inquiry.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    feedback.classList.remove('hidden', 'bg-green-50', 'text-green-700', 'border-green-200', 'bg-red-50', 'text-red-700', 'border-red-200');
                    
                    if(data.status === 'success') {
                        feedback.className = "text-center mt-4 p-3 rounded-lg bg-green-50 text-green-700 border border-green-200 font-medium";
                        feedback.innerText = data.message;
                        form.reset(); // clear fields on successful execution
                    } else {
                        feedback.className = "text-center mt-4 p-3 rounded-lg bg-red-50 text-red-700 border border-red-200 font-medium";
                        feedback.innerText = data.message;
                    }
                })
                .catch(error => {
                    feedback.className = "text-center mt-4 p-3 rounded-lg bg-red-50 text-red-700 border border-red-200 font-medium";
                    feedback.innerText = "Something went wrong. Please verify your connection status.";
                })
                .finally(() => {
                    // Restore original button layout state
                    submitBtn.innerHTML = originalBtnContent;
                    submitBtn.disabled = false;
                });
            });
        });
    </script>
</body>
</html>