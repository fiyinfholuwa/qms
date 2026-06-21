<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>THE SIEGE IS OVER! | Marital Settlement — MIV Rhema House</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,400;1,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Cormorant Garamond"', 'Georgia', 'serif'],
                        sans:  ['"Inter"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            50:  '#F0F4F8',
                            100: '#D9E2EC',
                            500: '#486581',
                            800: '#0B2545',
                            900: '#05162E',
                        },
                        redaccent: {
                            600: '#C8102E',
                            700: '#A30A22',
                        }
                    },
                    keyframes: {
                        fadeUp: {
                            '0%':   { opacity: '0', transform: 'translateY(24px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                    },
                    animation: {
                        'fade-up': 'fadeUp 0.35s ease both',
                    }
                }
            }
        }
    </script>
    <style>
        /* smooth scroll */
        html { scroll-behavior: smooth; font-size: 17px; }
        /* custom scrollbar (webkit) */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #F0F4F8; }
        ::-webkit-scrollbar-thumb { background: #0B2545; border-radius: 3px; }
    </style>
</head>
<body class="bg-white text-[#0B2545] font-sans antialiased">

    <!-- ========== WHATSAPP MODAL ========== -->
    <div id="wa-modal" class="fixed inset-0 z-[9999] flex items-center justify-center hidden" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeModal()"></div>

        <!-- Card -->
        <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-sm mx-4 p-8 z-10 text-center space-y-5 animate-fade-up">

            <!-- Close -->
            <button onclick="closeModal()" class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center rounded-full text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors" aria-label="Close">
                <i class="fas fa-xmark"></i>
            </button>

            <!-- Icon -->
            <div class="w-20 h-20 bg-green-500 rounded-full flex items-center justify-center mx-auto shadow-xl shadow-green-500/40">
                <i class="fab fa-whatsapp text-white text-5xl"></i>
            </div>

            <!-- Heading -->
            <div class="space-y-1">
                <span class="inline-flex items-center gap-1.5 bg-emerald-100 text-emerald-700 text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-full">
                    <i class="fas fa-circle-check"></i> Enrollment Confirmed
                </span>
                <h2 id="modal-title" class="font-serif text-4xl font-bold text-navy-800 mt-2 leading-tight">You're Now Enrolled!</h2>
                <p class="text-sm text-slate-400">Your profile has been securely saved to our database.</p>
            </div>

            <!-- Body text -->
            <p class="text-base text-slate-600 leading-relaxed">
                Join the <strong class="text-navy-800">Marital Covenant WhatsApp Group</strong> to connect with Pastor Peniela and begin your marital settlement journey alongside the community.
            </p>

            <!-- Actions -->
            <div class="space-y-3">
                <a href="https://chat.whatsapp.com/IYjLKSkgnRG1ZMpnysmW9o?s=cl&p=i&mlu=3" target="_blank" rel="noopener noreferrer"
                   class="w-full flex items-center justify-center gap-3 bg-green-500 hover:bg-green-600 active:scale-95 text-white font-bold py-4 px-6 rounded-2xl transition-all text-base shadow-lg shadow-green-500/30">
                    <i class="fab fa-whatsapp text-2xl"></i>
                    Join the Covenant WhatsApp Group
                    <i class="fas fa-arrow-right opacity-70"></i>
                </a>
                <button onclick="closeModal()" class="w-full text-sm text-slate-400 hover:text-slate-600 py-2 transition-colors">
                    I'll join the group later
                </button>
            </div>
        </div>
    </div>
    <!-- ========== /MODAL ========== -->


    <!-- Top Bar -->
    <div class="bg-redaccent-600 text-white text-center py-3.5 px-4 text-sm font-bold uppercase tracking-widest flex items-center justify-center gap-2.5">
        <i class="fas fa-fire animate-pulse"></i>
        "The Siege is Over!" — Divine Marital Settlement Covenant Portal
        <i class="fas fa-fire animate-pulse"></i>
    </div>

    <!-- Header / Nav -->
    <header class="border-b-4 border-navy-800 bg-white sticky top-0 z-50 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-col sm:flex-row items-center justify-between gap-4">

            <!-- Logo -->
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-redaccent-600 flex items-center justify-center text-white font-bold text-base shadow-md select-none">
                    MIV
                </div>
                <div>
                    <h1 class="font-serif text-2xl sm:text-3xl font-bold text-navy-800 leading-tight">THE SIEGE IS OVER</h1>
                    <p class="text-xs text-redaccent-600 font-bold uppercase tracking-widest">Marital Sanctuary Portal</p>
                </div>
            </div>

            <!-- Nav actions -->
            <div class="flex items-center gap-3">
                <span class="hidden sm:flex text-xs text-navy-800 font-semibold bg-navy-50 px-3 py-1.5 rounded-full border border-navy-100 items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping inline-block"></span>
                     Quick Marital Settlement Network
                </span>
                <a href="#registration-form" class="bg-navy-800 hover:bg-navy-900 text-white text-xs font-bold px-4 py-2 rounded-lg transition-colors flex items-center gap-2">
                    <i class="fas fa-user-plus"></i> Enroll Now
                </a>
            </div>
        </div>
    </header>


    <main class="max-w-4xl mx-auto px-4 py-12 space-y-14">

        <!-- ===== HERO ===== -->
        <section class="text-center space-y-5">
            <span style="display:none;" class="text-xs font-bold text-redaccent-600 tracking-widest uppercase bg-redaccent-600/10 px-4 py-1.5 rounded-full inline-flex items-center gap-2">
                <i class="fas fa-scroll"></i>
                MIV Apostolic Lead Manifesto
            </span>
            <h2 class="font-serif text-3xl sm:text-[2.6rem] text-navy-800 font-extrabold leading-snug tracking-tight">
                "It is NOT Good for a Believer<br class="hidden sm:block"> to be Lonely inside an Empty House"
            </h2>
            <p class="text-sm text-slate-500 font-serif italic max-w-xl mx-auto leading-relaxed">
                A compassionate seasonal cry and biological liberation burden shared by <strong>Pastor Peniela Eniayo Akintujoye</strong> — MIV Rhema House & Lead Facilitator, Love Straight Talks.
            </p>
            <div class="flex flex-wrap justify-center gap-3 pt-1">
                
                <span class="flex items-center gap-1.5 text-xs text-slate-600 bg-slate-50 border border-slate-200 px-3 py-2 rounded-full">
                    <i class="fas fa-shield-halved text-redaccent-600"></i> Safe &amp; Sanctified
                </span>
                <span class="flex items-center gap-1.5 text-xs text-slate-600 bg-slate-50 border border-slate-200 px-3 py-2 rounded-full">
                    <i class="fas fa-heart text-redaccent-600"></i> Covenant Community
                </span>
            </div>
        </section>


        <!-- ===== STORY SECTIONS ===== -->
        <div class="space-y-8">

            <!-- Part 1 -->
            <article class="bg-white border-2 border-navy-800/10 rounded-3xl p-6 sm:p-10 space-y-4 shadow-sm">
                <p class="inline-flex items-center gap-2 text-[10px] font-bold text-redaccent-600 uppercase tracking-wider font-mono">
                    <i class="fas fa-star"></i> Part 1: The Seasonal Burden
                </p>
                <p class="text-sm sm:text-base text-slate-800 leading-relaxed text-justify">
                    "I have a burden this season for all my brothers and sisters within our community and network who desire to be married but are having serious delays with their marital settlement."
                </p>
                <blockquote class="border-l-4 border-redaccent-600 bg-redaccent-600/5 p-4 rounded-r-2xl text-navy-800 font-serif text-xs sm:text-sm italic leading-relaxed">
                    <i class="fas fa-quote-left text-redaccent-600/30 text-xl mb-1 block"></i>
                    "Great brothers and sisters who have served the Lord and obeyed His word all their lives. Who have kept themselves from immorality; spiritual; well behaved. Should such people not be the first to be happily settled?"
                </blockquote>
            </article>

            <!-- Part 2 -->
            <article class="bg-white border-2 border-navy-800/10 rounded-3xl p-6 sm:p-10 space-y-4 shadow-sm">
                <p class="inline-flex items-center gap-2 text-[10px] font-bold text-redaccent-600 uppercase tracking-wider font-mono">
                    <i class="fas fa-star"></i> Part 2: The Lonely Big Furnished House
                </p>
                <p class="text-sm sm:text-base text-slate-800 leading-relaxed text-justify">
                    "A man in his late thirties, still a virgin, with many broken relationships — now tired of making another move — and yet he needs a woman in his life. It is not good, God said, for a man to be alone. To be alone inside a big house — well furnished but no wife; to be alone in his joy and struggles; to be alone in his thoughts and strategies; to be alone in the execution of his visions — <strong>IT IS NOT GOOD!</strong>"
                </p>
                <p class="text-sm sm:text-base text-slate-800 leading-relaxed text-justify">
                    "When will these my brothers find rest? First child at 45! At a time when some who married at 25 are already looking forward to being Grandfathers. I'm just burdened. This is not supposed to be. God must arise immediately for my brothers."
                </p>
            </article>

            <!-- Part 3 -->
            <article class="bg-slate-50 border-2 border-navy-800 rounded-3xl p-6 sm:p-10 space-y-6">
                <p class="inline-flex items-center gap-2 text-[10px] font-bold text-redaccent-600 uppercase tracking-wider font-mono">
                    <i class="fas fa-star"></i> Part 3: Biological Regulation vs. Traditional Myth
                </p>
                <div class="space-y-4 text-sm sm:text-base text-slate-900 leading-relaxed">
                    <p class="text-justify">
                        "This man also has sexual drive — strong — but he's a Christian. He can't have sex outside the confines of marriage. As he battles the biological need to regulate his sperm production, he has sex dreams to trigger him to release involuntarily — what is called wet dreams — something completely biological. But soon, he's told he has a spirit wife and then psychological and spiritual bondage begins."
                    </p>
                    <p class="font-medium text-redaccent-600 text-justify">
                        "Some have resorted to porn and masturbation to get relief when they should be releasing righteously into the honey pot of a beautiful daughter of Zion. Unfortunately, porn and masturbation has brought the spirit of lust into their lives; drowning them in guilt and an unstable walk with God."
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-white border border-redaccent-600/20 p-4 rounded-xl space-y-2 shadow-sm">
                        <span class="flex items-center gap-1.5 text-xs font-bold text-redaccent-600 uppercase font-mono">
                            <i class="fas fa-circle-xmark text-base"></i>
                            Myth Spun by Uninformed Leaders
                        </span>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            "You are under severe watery demonic marital lockouts because you experienced involuntary wet discharges during sleep."
                        </p>
                    </div>
                    <div class="bg-white border border-emerald-400/40 p-4 rounded-xl space-y-2 shadow-sm">
                        <span class="flex items-center gap-1.5 text-xs font-bold text-emerald-700 uppercase font-mono">
                            <i class="fas fa-circle-check text-base"></i>
                            Pst. Akintujoye's Biological Truth
                        </span>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Wet dreams are purely involuntary endocrine regulatory releases configured by God — entirely distinct from voluntary masturbation.
                        </p>
                    </div>
                </div>
            </article>

            <!-- Part 4 -->
            <article class="bg-white border-2 border-navy-800/10 rounded-3xl p-6 sm:p-10 space-y-4 shadow-sm">
                <p class="inline-flex items-center gap-2 text-[10px] font-bold text-redaccent-600 uppercase tracking-wider font-mono">
                    <i class="fas fa-star"></i> Part 4: Honoring Purity above Age 30
                </p>
                <p class="text-sm sm:text-base text-slate-800 leading-relaxed text-justify">
                    "I don't want the ministry of preaching sexual purity to thirty-seven year old sisters. At that age, they should be having a fulfilling sexual life with their husbands. A man who loves and adores them — who treats them like the daughter of a King that they are."
                </p>
                <blockquote class="border-l-4 border-redaccent-600 bg-slate-50 p-4 rounded-r-xl text-slate-800 font-serif italic text-xs leading-relaxed text-justify">
                    "I'm surrounded by 32, 34, 37 year old virgin sisters and I can no longer hold my peace. Great sisters who have served the Lord and obeyed His word all their lives. Who have kept themselves from immorality; spiritual; well behaved. Should such people not be the first to be happily settled?"
                </blockquote>
                <p class="text-sm sm:text-base text-slate-800 leading-relaxed text-justify">
                    "These beautiful sisters deserve to be happy and fulfilled. They deserve to have their emotional needs met. They deserve to have their sexual urges satisfied. They deserve to have their own children just like any of us."
                </p>
            </article>

            <!-- Part 5 -->
            <article class="bg-navy-50/60 border border-navy-800/10 rounded-3xl p-6 sm:p-10 space-y-4 shadow-sm">
                <p class="inline-flex items-center gap-2 text-[10px] font-bold text-redaccent-600 uppercase tracking-wider font-mono">
                    <i class="fas fa-star"></i> Part 5: The Emergency Ovulation Counseling Case
                </p>
                <p class="text-sm sm:text-base text-slate-800 leading-relaxed text-justify">
                    "One requested to see me as an emergency recently. She believes she's going through a spiritual problem. Around her ovulation time, she usually has sexual dreams that leave physical signs of wetness when she wakes up. She requested for serious prayers and deliverance. If she had fallen into the hands of some honest but uninformed pastors — 'it's a spiritual problem; she has a spirit husband.'"
                </p>
                <div class="p-5 bg-white border border-navy-800/10 rounded-2xl shadow-sm space-y-2">
                    <span class="flex items-center gap-1.5 text-[10px] font-mono text-redaccent-600 font-bold uppercase">
                        <i class="fas fa-fire"></i> Counselor Report
                    </span>
                    <p class="text-xs sm:text-sm italic text-slate-800 font-serif leading-relaxed">
                        "I looked at this sister straight in the eyes with much compassion and told her, 'I don't think you have a spiritual problem. You are a thirty-seven year old virgin. You need to resume having sex. It's long overdue.' We spent the next one hour praying together for her marital settlement. That's the solution to the problem."
                    </p>
                </div>
            </article>

            <!-- Part 6 -->
            <article class="bg-white border-2 border-navy-800/10 rounded-3xl p-6 sm:p-10 space-y-4 shadow-sm">
                <p class="inline-flex items-center gap-2 text-[10px] font-bold text-redaccent-600 uppercase tracking-wider font-mono">
                    <i class="fas fa-star"></i> Part 6: Clinical Validation &amp; Marriage Stop
                </p>
                <p class="text-sm sm:text-base text-slate-800 leading-relaxed text-justify">
                    "All I know is that when I got married and started having sex frequently, wet dreams stopped completely — something that started since I was thirteen. And it's understandable. Since sexual urges are no longer bottled and there's periodic release of produced sperms, there was no more a need for the body to trigger wet dreams to regulate itself."
                </p>
            </article>

            <!-- Part 7 -->
            <article class="bg-gradient-to-br from-navy-800 to-navy-900 text-white rounded-3xl p-6 sm:p-10 space-y-5 shadow-lg">
                <p class="inline-flex items-center gap-2 text-[10px] font-bold text-yellow-300 uppercase tracking-wider font-mono">
                    <i class="fas fa-star animate-pulse"></i> Part 7: The Covenant Convocation Setup
                </p>
                <p class="text-sm sm:text-base text-slate-200 leading-relaxed text-justify">
                    "I am therefore led to call a convocation of all brothers and sisters experiencing marital delay in our community and network; or anyone else who's interested in this. God wants to settle all of you this season through wisdom nuggets I'll be sharing in writing on this platform. Some of our delays are self-inflicted — a product of a lack of wisdom."
                </p>
                <div class="flex flex-wrap gap-3">
                    <span class="flex items-center gap-2 bg-white/10 border border-white/10 px-3 py-1.5 rounded-full text-xs text-white">
                        <i class="fas fa-calendar-days text-yellow-300"></i> 4–6 Month Program
                    </span>
                    <span class="flex items-center gap-2 bg-white/10 border border-white/10 px-3 py-1.5 rounded-full text-xs text-white">
                        <i class="fas fa-users text-yellow-300"></i> Open Community
                    </span>
                    <span class="flex items-center gap-2 bg-white/10 border border-white/10 px-3 py-1.5 rounded-full text-xs text-white">
                        <i class="fas fa-book-bible text-yellow-300"></i> Wisdom-Led
                    </span>
                </div>
            </article>

            <!-- Part 8 -->
            <article class="bg-white border-2 border-redaccent-600 rounded-3xl p-6 sm:p-10 space-y-4 shadow-md">
                <p class="inline-flex items-center gap-2 text-[10px] font-bold text-redaccent-600 uppercase tracking-wider font-mono">
                    <i class="fas fa-star"></i> Part 8: The Christian Matchmaking Ecosystem
                </p>
                <p class="text-sm sm:text-base text-slate-800 leading-relaxed text-justify font-bold">
                    "By the end of the program in four to six months, a lot of you would either be in a relationship already by the grace of God or about to enter one. Hope in and let's experience the miraculous together."
                </p>
                <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase font-mono">Your Covenant Brother</p>
                        <p class="font-serif text-base font-bold text-navy-800">Peniela Eniayo Akintujoye</p>
                        <p class="text-xs text-redaccent-600 font-semibold">Pastor, MIV Rhema House &amp; Lead Facilitator</p>
                    </div>
                    <a href="#registration-form" class="flex items-center gap-2 bg-redaccent-600 hover:bg-redaccent-700 text-white text-xs font-bold px-5 py-3 rounded-xl transition-colors shadow">
                        <i class="fas fa-arrow-down"></i> Register Now
                    </a>
                </div>
            </article>

        </div>


        <!-- ===== REGISTRATION FORM ===== -->
        <section id="registration-form" class="border-4 border-navy-800 rounded-3xl p-6 sm:p-10 bg-white shadow-lg space-y-7">

            <div class="text-center max-w-md mx-auto space-y-2">
                <span class="inline-flex items-center gap-1.5 bg-navy-800 text-white text-[9px] font-bold uppercase tracking-widest px-3 py-1 rounded-full">
                    <i class="fas fa-lock text-[9px]"></i> Secure Registration
                </span>
                <h3 class="font-serif text-2xl sm:text-3xl text-navy-800 font-bold mt-1">Marital Sanctuary Enrollment Form</h3>
            </div>

            <!-- Status message (shown on error) -->
            <div id="form-status" class="hidden p-4 rounded-xl text-sm font-semibold text-center"></div>

            <form id="enroll-form" class="space-y-5" novalidate>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Full Name -->
                    <div>
                        <label for="f-name" class="block text-xs font-bold text-navy-800 mb-1.5">
                            <i class="fas fa-user text-redaccent-600 mr-1"></i> Full Name <span class="text-redaccent-600">*</span>
                        </label>
                        <input id="f-name" name="name" type="text" required autocomplete="name"
                               class="w-full border border-slate-200 rounded-xl p-3 text-sm focus:outline-none focus:border-redaccent-600 focus:ring-2 focus:ring-redaccent-600/20 placeholder-slate-300 transition-all"
                               placeholder="e.g. Sister Deborah Adebayo">
                    </div>
                    <!-- WhatsApp -->
                    <div>
                        <label for="f-phone" class="block text-xs font-bold text-navy-800 mb-1.5">
                            <i class="fab fa-whatsapp text-green-600 mr-1"></i> WhatsApp Number <span class="text-redaccent-600">*</span>
                        </label>
                        <input id="f-phone" name="phone" type="tel" required autocomplete="tel"
                               class="w-full border border-slate-200 rounded-xl p-3 text-sm focus:outline-none focus:border-redaccent-600 focus:ring-2 focus:ring-redaccent-600/20 placeholder-slate-300 transition-all"
                               placeholder="e.g. +234 801 234 5678">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <!-- Age -->
                    <div>
                        <label for="f-age" class="block text-xs font-bold text-navy-800 mb-1.5">
                            <i class="fas fa-cake-candles text-redaccent-600 mr-1"></i> Age <span class="text-redaccent-600">*</span>
                        </label>
                        <input id="f-age" name="age" type="number" required min="18" max="100"
                               class="w-full border border-slate-200 rounded-xl p-3 text-sm focus:outline-none focus:border-redaccent-600 focus:ring-2 focus:ring-redaccent-600/20 placeholder-slate-300 transition-all"
                               placeholder="e.g. 34">
                    </div>
                    <!-- Gender -->
                    <div>
                        <label for="f-gender" class="block text-xs font-bold text-navy-800 mb-1.5">
                            <i class="fas fa-venus-mars text-redaccent-600 mr-1"></i> Gender <span class="text-redaccent-600">*</span>
                        </label>
                        <select id="f-gender" name="gender" required
                                class="w-full border border-slate-200 rounded-xl p-3 text-sm bg-white focus:outline-none focus:border-redaccent-600 focus:ring-2 focus:ring-redaccent-600/20 transition-all">
                            <option value="">Select gender</option>
                            <option value="female">Sister (Female)</option>
                            <option value="male">Brother (Male)</option>
                        </select>
                    </div>
                    <!-- Location -->
                    <div>
                        <label for="f-location" class="block text-xs font-bold text-navy-800 mb-1.5">
                            <i class="fas fa-location-dot text-redaccent-600 mr-1"></i> Location <span class="text-redaccent-600">*</span>
                        </label>
                        <input id="f-location" name="location" type="text" required autocomplete="address-level2"
                               class="w-full border border-slate-200 rounded-xl p-3 text-sm focus:outline-none focus:border-redaccent-600 focus:ring-2 focus:ring-redaccent-600/20 placeholder-slate-300 transition-all"
                               placeholder="e.g. Lagos, Nigeria">
                    </div>
                </div>

                <!-- Occupation -->
                <div>
                    <label for="f-occupation" class="block text-xs font-bold text-navy-800 mb-1.5">
                        <i class="fas fa-briefcase text-redaccent-600 mr-1"></i> Professional Occupation
                    </label>
                    <input id="f-occupation" name="occupation" type="text" autocomplete="organization-title"
                           class="w-full border border-slate-200 rounded-xl p-3 text-sm focus:outline-none focus:border-redaccent-600 focus:ring-2 focus:ring-redaccent-600/20 placeholder-slate-300 transition-all"
                           placeholder="e.g. Registered Nurse">
                </div>

                <!-- Virgin checkbox -->
                <div style="display:none;" class="flex items-start gap-3 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                    <input type="checkbox" name="is_virgin" id="f-virgin" class="w-4 h-4 mt-0.5 accent-amber-500 cursor-pointer">
                    <label for="f-virgin" class="text-xs text-navy-900 font-semibold leading-relaxed cursor-pointer select-none">
                        <i class="fas fa-gem text-amber-500 mr-1"></i>
                        I am an <strong>"Of-Age Virgin"</strong> (age 30+ committed to purity) — flag my profile for Pastor Peniela's fast-track review.
                    </label>
                </div>

                <!-- Submit -->
                <button type="submit" id="submit-btn"
                        class="w-full bg-redaccent-600 hover:bg-redaccent-700 active:scale-[.98] disabled:opacity-60 disabled:cursor-not-allowed text-white font-bold py-4 px-6 rounded-xl text-sm tracking-wider uppercase shadow-lg shadow-redaccent-600/30 transition-all flex items-center justify-center gap-2">
                    <i id="btn-icon" class="fas fa-fire"></i>
                    <span id="btn-text">Submit</span>
                </button>

            </form>
        </section>


        <!-- ===== FAQ ===== -->
        <section class="space-y-5">
            <div class="text-center max-w-xl mx-auto space-y-1">
                <h3 class="font-serif text-2xl text-navy-800 font-bold">Frequently Answered Truths</h3>
                <p class="text-xs text-slate-500">Separating scientific biology from traditional spiritual errors.</p>
            </div>
            <div class="space-y-3">

                <div class="border border-slate-200 rounded-xl overflow-hidden bg-white hover:border-navy-800/30 transition-colors cursor-pointer" onclick="toggleFaq(0)">
                    <div class="flex justify-between items-center font-bold text-sm text-navy-800 p-4">
                        <span class="flex items-center gap-2">
                            <i class="fas fa-circle-question text-redaccent-600"></i>
                            What causes nocturnal orgasms (wet dreams)?
                        </span>
                        <i id="faq-icon-0" class="fas fa-plus text-redaccent-600 text-xs flex-shrink-0 transition-transform"></i>
                    </div>
                    <div id="faq-ans-0" class="hidden px-4 pb-4 text-xs text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                        Nocturnal wet dreams are a normal outcome of natural biological pressure. Inside unmarried virgins who maintain strict lifestyle holiness, the ovaries and prostate continue to synthesize fluids. These fluids build up biological pressure and are naturally released during sleep. It has absolutely no bearing with spiritual spousal covenants!
                    </div>
                </div>

                <div class="border border-slate-200 rounded-xl overflow-hidden bg-white hover:border-navy-800/30 transition-colors cursor-pointer" onclick="toggleFaq(1)">
                    <div class="flex justify-between items-center font-bold text-sm text-navy-800 p-4">
                        <span class="flex items-center gap-2">
                            <i class="fas fa-circle-question text-redaccent-600"></i>
                            A leader said 'you have a water spirit husband' — is that true?
                        </span>
                        <i id="faq-icon-1" class="fas fa-plus text-redaccent-600 text-xs flex-shrink-0"></i>
                    </div>
                    <div id="faq-ans-1" class="hidden px-4 pb-4 text-xs text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                        No. Pastor Peniela teaches that we must separate biology from demonic mythology. Traditional leaders often lack scientific clarity regarding biological safety-regulation functions. Experiencing nocturnal emission is proof of sound endocrine wellness — not demonic attack.
                    </div>
                </div>

            </div>
        </section>

    </main>


    <!-- Footer -->
    <footer class="border-t border-navy-100 bg-navy-50 py-10 text-center text-xs text-navy-500 space-y-2 mt-12">
        <p class="flex items-center justify-center gap-2 font-bold text-navy-300 text-sm">
            <!-- <i class="fas fa-church text-redaccent-600"></i> -->
            Developed By   Rhema House Media
        </p>
        
    </footer>


    <script>
        /* ---- Modal ---- */
        function openModal() {
            document.getElementById('wa-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        function closeModal() {
            document.getElementById('wa-modal').classList.add('hidden');
            document.body.style.overflow = '';
        }
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

        /* ---- Form submit ---- */
        document.getElementById('enroll-form').addEventListener('submit', async function (e) {
            e.preventDefault();

            const btn     = document.getElementById('submit-btn');
            const icon    = document.getElementById('btn-icon');
            const text    = document.getElementById('btn-text');
            const status  = document.getElementById('form-status');

            btn.disabled    = true;
            icon.className  = 'fas fa-spinner fa-spin';
            text.textContent = 'Submitting…';
            status.className = 'hidden';

            try {
                const res  = await fetch('submit.php', { method: 'POST', body: new FormData(this) });
                const data = await res.json();

                if (data.success) {
                    this.reset();
                    openModal();
                } else {
                    showStatus(data.message || 'Submission failed. Please try again.', 'error');
                }
            } catch (_) {
                showStatus('Network error — please check your connection and try again.', 'error');
            } finally {
                btn.disabled    = false;
                icon.className  = 'fas fa-fire';
                text.textContent = 'Step Into Matrimonial Covenant Delivery';
            }
        });

        function showStatus(msg, type) {
            const el = document.getElementById('form-status');
            el.textContent = msg;
            el.className = type === 'error'
                ? 'block p-4 rounded-xl text-sm font-semibold text-center bg-red-50 border border-red-200 text-red-700'
                : 'block p-4 rounded-xl text-sm font-semibold text-center bg-emerald-50 border border-emerald-200 text-emerald-700';
        }

        /* ---- FAQ accordion ---- */
        function toggleFaq(i) {
            const ans  = document.getElementById('faq-ans-'  + i);
            const icon = document.getElementById('faq-icon-' + i);
            const open = !ans.classList.contains('hidden');
            ans.classList.toggle('hidden', open);
            icon.className = (open ? 'fas fa-plus' : 'fas fa-minus') + ' text-redaccent-600 text-xs flex-shrink-0';
        }
    </script>

</body>
</html>
