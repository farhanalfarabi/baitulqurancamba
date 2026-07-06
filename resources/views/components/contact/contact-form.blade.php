{{-- Contact Info + Form Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">

    {{-- Contact Info Cards --}}
    <div class="flex flex-col lg:flex-row gap-[40px] lg:gap-[80px] items-start w-full">
        {{-- Left: Info --}}
        <div class="w-full lg:w-[480px] xl:w-[540px] flex flex-col gap-[30px] md:gap-[40px] shrink-0">
            <div class="flex flex-col gap-[10px] md:gap-[20px]">
                <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px] w-fit">
                    <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Contact Us</p>
                </div>
                <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3]">Feel Free To Connect With Us</h2>
                <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[18px] leading-[1.5]">
                    We value open communication and are eager to assist you with any inquiries. Feel free to reach out to us through any of the following contact methods.
                </p>
            </div>

            {{-- Contact Details --}}
            <div class="flex flex-col gap-[14px] md:gap-[16px]">
                @foreach([
                    [
                        'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
                        'label' => 'Email Address',
                        'value' => 'hello@littlelearners.com',
                        'bg'    => 'bg-[#ffdecc]',
                    ],
                    [
                        'icon' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z',
                        'label' => 'Phone Number',
                        'value' => '+91 91813 23 2309',
                        'bg'    => 'bg-[#cce8ff]',
                    ],
                    [
                        'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
                        'label' => 'Location',
                        'value' => 'Somewhere in the World',
                        'bg'    => 'bg-[#ccffe8]',
                    ],
                    [
                        'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                        'label' => 'Office Hours',
                        'value' => '9am – 6pm, Monday to Friday',
                        'bg'    => 'bg-[#fdf4e8]',
                    ],
                ] as $info)
                <div class="bg-white border-2 border-[#262626] flex gap-[16px] items-center p-[16px] md:p-[20px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
                    <div class="{{ $info['bg'] }} border-2 border-[#262626] flex items-center justify-center p-[10px] md:p-[12px] rounded-[10px] shrink-0">
                        <svg class="size-[22px] md:size-[26px]" viewBox="0 0 24 24" fill="none" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="{{ $info['icon'] }}"/>
                        </svg>
                    </div>
                    <div class="flex flex-col gap-[2px]">
                        <p class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px] leading-[1.5]">{{ $info['label'] }}</p>
                        <p class="font-['Outfit'] font-medium text-[#262626] text-[15px] md:text-[16px] leading-[1.5]">{{ $info['value'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Social Media --}}
            <div class="flex gap-[12px] items-center">
                @foreach([
                    ['label' => 'Facebook',  'icon' => 'M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z'],
                    ['label' => 'Twitter',   'icon' => 'M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z'],
                    ['label' => 'Instagram', 'icon' => 'M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37zm1.5-4.87h.01M6.5 19.5h11a3 3 0 003-3v-11a3 3 0 00-3-3h-11a3 3 0 00-3 3v11a3 3 0 003 3z'],
                ] as $social)
                <a href="#" class="bg-[#ffdecc] border-2 border-[#262626] flex items-center justify-center p-[14px] rounded-[10px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all" aria-label="{{ $social['label'] }}">
                    <svg class="size-[22px]" viewBox="0 0 24 24" fill="none" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="{{ $social['icon'] }}"/>
                    </svg>
                </a>
                @endforeach
            </div>
        </div>

        {{-- Right: Contact Form --}}
        <div class="w-full flex-1 flex flex-col isolate">
            {{-- Form container with shadow --}}
            <div class="bg-white border-2 border-[#262626] flex flex-col gap-[30px] md:gap-[50px] p-[24px] md:p-[60px] xl:p-[100px] rounded-[12px] shadow-[8px_8px_0px_1px_#1e1e1e] w-full">
                {{-- Form Header --}}
                <div class="flex flex-col gap-[10px] md:gap-[16px]">
                    <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[28px] md:text-[36px] leading-[1.3]">Contact Form</h3>
                    <p class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[16px] md:text-[18px] leading-[1.5]">Student Information</p>
                    <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[14px] md:text-[16px] leading-[1.5]">
                        If you have specific questions or wish to request more information about Little Learners Academy, please complete the contact form below. Kindly provide the following details to help us better understand your needs.
                    </p>
                </div>

                {{-- Form --}}
                <form class="flex flex-col gap-[24px] md:gap-[30px]">
                    {{-- Row 1: Parent Name + Email --}}
                    <div class="flex flex-col md:flex-row gap-[20px] md:gap-[30px] xl:gap-[50px]">
                        <div class="flex flex-col gap-[10px] md:gap-[14px] flex-1">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[16px] md:text-[20px] leading-[1.5]">Parent Name</label>
                            <input type="text" placeholder="Enter Parent Name"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[16px] md:text-[18px] p-[16px] md:p-[24px] rounded-[8px] w-full focus:outline-none focus:border-[#ff8d4d] transition-colors">
                        </div>
                        <div class="flex flex-col gap-[10px] md:gap-[14px] flex-1">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[16px] md:text-[20px] leading-[1.5]">Email Address</label>
                            <input type="email" placeholder="Enter Email Address"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[16px] md:text-[18px] p-[16px] md:p-[24px] rounded-[8px] w-full focus:outline-none focus:border-[#ff8d4d] transition-colors">
                        </div>
                    </div>

                    {{-- Row 2: Phone + Student Name --}}
                    <div class="flex flex-col md:flex-row gap-[20px] md:gap-[30px] xl:gap-[50px]">
                        <div class="flex flex-col gap-[10px] md:gap-[14px] flex-1">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[16px] md:text-[20px] leading-[1.5]">Phone Number</label>
                            <input type="tel" placeholder="Enter Phone Number"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[16px] md:text-[18px] p-[16px] md:p-[24px] rounded-[8px] w-full focus:outline-none focus:border-[#ff8d4d] transition-colors">
                        </div>
                        <div class="flex flex-col gap-[10px] md:gap-[14px] flex-1">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[16px] md:text-[20px] leading-[1.5]">Student Name</label>
                            <input type="text" placeholder="Enter Student Name"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[16px] md:text-[18px] p-[16px] md:p-[24px] rounded-[8px] w-full focus:outline-none focus:border-[#ff8d4d] transition-colors">
                        </div>
                    </div>

                    {{-- Row 3: Student Age + Program --}}
                    <div class="flex flex-col md:flex-row gap-[20px] md:gap-[30px] xl:gap-[50px]">
                        <div class="flex flex-col gap-[10px] md:gap-[14px] flex-1">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[16px] md:text-[20px] leading-[1.5]">Student Age</label>
                            <input type="number" min="2" max="6" placeholder="Enter Student Age"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[16px] md:text-[18px] p-[16px] md:p-[24px] rounded-[8px] w-full focus:outline-none focus:border-[#ff8d4d] transition-colors">
                        </div>
                        <div class="flex flex-col gap-[10px] md:gap-[14px] flex-1">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[16px] md:text-[20px] leading-[1.5]">Program of Interest</label>
                            <div class="relative">
                                <select class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[16px] md:text-[18px] p-[16px] md:p-[24px] rounded-[8px] w-full appearance-none focus:outline-none focus:border-[#ff8d4d] transition-colors cursor-pointer">
                                    <option value="" disabled selected class="text-[#59595a]">Select Program</option>
                                    <option value="pre-nursery">Pre-Nursery (Age 2–3)</option>
                                    <option value="nursery">Nursery (Age 3–4)</option>
                                    <option value="kindergarten">Kindergarten (Age 4–5)</option>
                                </select>
                                <div class="absolute right-[16px] md:right-[24px] top-1/2 -translate-y-1/2 pointer-events-none">
                                    <svg class="size-[20px]" viewBox="0 0 24 24" fill="none" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Message --}}
                    <div class="flex flex-col gap-[10px] md:gap-[14px]">
                        <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[16px] md:text-[20px] leading-[1.5]">Message</label>
                        <textarea rows="5" placeholder="Enter your Message"
                            class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[16px] md:text-[18px] p-[16px] md:p-[24px] rounded-[8px] w-full focus:outline-none focus:border-[#ff8d4d] transition-colors resize-none"></textarea>
                    </div>

                    {{-- Submit --}}
                    <button type="submit"
                        class="bg-[#ff8d4d] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[20px] px-[40px] py-[16px] md:py-[20px] rounded-[8px] shadow-[4px_4px_0px_#262626] w-full hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                        Submit Information
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
