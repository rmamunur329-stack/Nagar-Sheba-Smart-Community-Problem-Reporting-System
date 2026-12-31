<?php
class Location {
    public static $districts = [
        "Dhaka" => [
            "Dhaka", "Faridpur", "Gazipur", "Gopalganj", "Kishoreganj", "Madaripur", "Manikganj",
            "Munshiganj", "Narayanganj", "Narsingdi", "Rajbari", "Shariatpur", "Tangail"
        ],
        "Chattogram" => [
            "Bandarban", "Brahmanbaria", "Chandpur", "Chattogram", "Cumilla", "Cox's Bazar",
            "Feni", "Khagrachhari", "Lakshmipur", "Noakhali", "Rangamati"
        ],
        "Rajshahi" => [
            "Bogura", "Joypurhat", "Naogaon", "Natore", "Chapainawabganj", "Pabna", "Rajshahi",
            "Sirajganj"
        ],
        "Khulna" => [
            "Bagerhat", "Chuadanga", "Jashore", "Jhenaidah", "Khulna", "Kushtia", "Magura",
            "Meherpur", "Narail", "Satkhira"
        ],
        "Barishal" => [
            "Barguna", "Barishal", "Bhola", "Jhalokati", "Patuakhali", "Pirojpur"
        ],
        "Sylhet" => [
            "Habiganj", "Moulvibazar", "Sunamganj", "Sylhet"
        ],
        "Rangpur" => [
            "Dinajpur", "Gaibandha", "Kurigram", "Lalmonirhat", "Nilphamari", "Panchagarh",
            "Rangpur", "Thakurgaon"
        ],
        "Mymensingh" => [
            "Jamalpur", "Mymensingh", "Netrokona", "Sherpur"
        ],
    ];

    public static $upazilas = [
        "Dhaka" => [
            "Dhamrai", "Dohar", "Keraniganj", "Nawabganj", "Savar"
        ],
        "Faridpur" => [
            "Alfadanga", "Bhanga", "Boalmari", "Charbhadrasan", "Faridpur Sadar", "Madhukhali",
            "Nagarkanda", "Sadarpur", "Saltha"
        ],
        "Gazipur" => [
            "Gazipur Sadar", "Kaliakair", "Kaliganj", "Kapasia", "Sreepur"
        ],
        "Gopalganj" => [
            "Gopalganj Sadar", "Kashiani", "Kotalipara", "Muksudpur", "Tungipara"
        ],
        "Kishoreganj" => [
            "Austagram", "Bajitpur", "Bhairab", "Hossainpur", "Itna", "Karimganj", "Katiadi",
            "Kishoreganj Sadar", "Kuliarchar", "Mithamain", "Nikli", "Pakundia", "Tarail"
        ],
        "Madaripur" => [
            "Madaripur Sadar", "Kalkini", "Rajoir", "Shibchar", "Dasar"
        ],
        "Manikganj" => [
            "Daulatpur", "Ghior", "Harirampur", "Manikganj Sadar", "Saturia", "Shibalaya",
            "Singair"
        ],
        "Munshiganj" => [
            "Gazaria", "Louhajang", "Munshiganj Sadar", "Sirajdikhan", "Sreenagar", "Tongibari"
        ],
        "Narayanganj" => [
            "Araihazar", "Bandar", "Narayanganj Sadar", "Rupganj", "Sonargaon"
        ],
        "Narsingdi" => [
            "Belabo", "Monohardi", "Narsingdi Sadar", "Palash", "Raipura", "Shibpur"
        ],
        "Rajbari" => [
            "Baliakandi", "Goalanda", "Kalukhali", "Pangsha", "Rajbari Sadar"
        ],
        "Shariatpur" => [
            "Bhedarganj", "Damudya", "Gosairhat", "Jajira", "Naria", "Shariatpur Sadar"
        ],
        "Tangail" => [
            "Basail", "Bhuapur", "Delduar", "Dhanbari", "Ghatail", "Gopalpur", "Kalihati",
            "Madhupur", "Mirzapur", "Nagarpur", "Sakhipur", "Tangail Sadar"
        ],
        "Bandarban" => [
            "Alikadam", "Bandarban Sadar", "Lama", "Naikhongchhari", "Rowangchhari", "Ruma",
            "Thanchi"
        ],
        "Brahmanbaria" => [
            "Akhaura", "Ashuganj", "Bancharampur", "Bijoynagar", "Brahmanbaria Sadar", "Kasba",
            "Nabinagar", "Nasirnagar", "Sarail"
        ],
        "Chandpur" => [
            "Chandpur Sadar", "Faridganj", "Haimchar", "Hajiganj", "Kachua", "Matlab Dakshin",
            "Matlab Uttar", "Shahrasti"
        ],
        "Chattogram" => [
            "Anwara", "Banshkhali", "Boalkhali", "Chandanaish", "Fatikchhari", "Hathazari",
            "Karnaphuli", "Lohagara", "Mirsharai", "Patiya", "Rangunia", "Raozan", "Sandwip",
            "Satkania", "Sitakunda"
        ],
        "Cumilla" => [
            "Barura", "Brahmanpara", "Burichang", "Chandina", "Chauddagram",
            "Cumilla Adarsha Sadar", "Cumilla Sadar Dakshin", "Daudkandi", "Debidwar", "Homna",
            "Laksam", "Lalmai", "Meghna", "Monoharganj", "Muradnagar", "Nangalkot", "Titas"
        ],
        "Cox's Bazar" => [
            "Chakaria", "Cox's Bazar Sadar", "Eidgaon", "Kutubdia", "Maheshkhali", "Pekua",
            "Ramu", "Teknaf", "Ukhiya"
        ],
        "Feni" => [
            "Chhagalnaiya", "Daganbhuiyan", "Feni Sadar", "Fulgazi", "Parshuram", "Sonagazi"
        ],
        "Khagrachhari" => [
            "Dighinala", "Khagrachhari Sadar", "Lakshmichhari", "Mahalchhari", "Manikchhari",
            "Matiranga", "Panchhari", "Ramgarh"
        ],
        "Lakshmipur" => [
            "Kamalnagar", "Lakshmipur Sadar", "Raipur", "Ramganj", "Ramgati"
        ],
        "Noakhali" => [
            "Begumganj", "Chatkhil", "Companiganj", "Hatiya", "Kabirhat", "Noakhali Sadar",
            "Senbagh", "Sonaimuri", "Subarnachar"
        ],
        "Rangamati" => [
            "Baghaichhari", "Barkal", "Kawkhali", "Belaichhari", "Juraichhari", "Langadu",
            "Naniarchar", "Rajasthali", "Rangamati Sadar"
        ],
        "Bogura" => [
            "Adamdighi", "Bogura Sadar", "Dhunat", "Dhupchanchia", "Gabtali", "Kahaloo",
            "Nandigram", "Sariakandi", "Shajahanpur", "Sherpur", "Shibganj", "Sonatala"
        ],
        "Joypurhat" => [
            "Akkelpur", "Joypurhat Sadar", "Kalai", "Khetlal", "Panchbibi"
        ],
        "Naogaon" => [
            "Atrai", "Badalgachhi", "Dhamoirhat", "Manda", "Mahadebpur", "Naogaon Sadar",
            "Niamatpur", "Patnitala", "Porsha", "Raninagar", "Sapahar"
        ],
        "Natore" => [
            "Bagatipara", "Baraigram", "Gurudaspur", "Lalpur", "Natore Sadar", "Singra",
            "Naldanga"
        ],
        "Chapainawabganj" => [
            "Bholahat", "Gomostapur", "Nachole", "Chapainawabganj Sadar", "Shibganj"
        ],
        "Pabna" => [
            "Atgharia", "Bera", "Bhangura", "Chatmohar", "Faridpur", "Ishwardi", "Pabna Sadar",
            "Santhia", "Sujanagar"
        ],
        "Rajshahi" => [
            "Bagha", "Bagmara", "Charghat", "Durgapur", "Godagari", "Mohanpur", "Paba", "Puthia",
            "Tanore"
        ],
        "Sirajganj" => [
            "Belkuchi", "Chauhali", "Kamarkhanda", "Kazipur", "Raiganj", "Shahjadpur",
            "Sirajganj Sadar", "Tarash", "Ullahpara"
        ],
        "Bagerhat" => [
            "Bagerhat Sadar", "Chitalmari", "Fakirhat", "Kachua", "Mollahat", "Mongla",
            "Morrelganj", "Rampal", "Sarankhola"
        ],
        "Chuadanga" => [
            "Alamdanga", "Chuadanga Sadar", "Damurhuda", "Jibannagar"
        ],
        "Jashore" => [
            "Abhaynagar", "Bagherpara", "Chaugachha", "Jhikargachha", "Keshabpur",
            "Jashore Sadar", "Manirampur", "Sharsha"
        ],
        "Jhenaidah" => [
            "Harinakunda", "Jhenaidah Sadar", "Kaliganj", "Kotchandpur", "Maheshpur",
            "Shailkupa"
        ],
        "Khulna" => [
            "Batiaghata", "Dacope", "Dighalia", "Dumuria", "Koyra", "Paikgachha", "Phultala",
            "Rupsa", "Terokhada"
        ],
        "Kushtia" => [
            "Bheramara", "Daulatpur", "Khoksa", "Kushtia Sadar", "Kumarkhali", "Mirpur"
        ],
        "Magura" => [
            "Magura Sadar", "Mohammadpur", "Shalikha", "Sreepur"
        ],
        "Meherpur" => [
            "Gangni", "Meherpur Sadar", "Mujibnagar"
        ],
        "Narail" => [
            "Kalia", "Lohagara", "Narail Sadar"
        ],
        "Satkhira" => [
            "Assasuni", "Debhata", "Kalaroa", "Kaliganj", "Satkhira Sadar", "Shyamnagar", "Tala"
        ],
        "Barguna" => [
            "Amtali", "Bamna", "Barguna Sadar", "Betagi", "Patharghata", "Taltali"
        ],
        "Barishal" => [
            "Agailjhara", "Babuganj", "Bakerganj", "Banaripara", "Gaurnadi", "Hizla",
            "Barishal Sadar", "Mehendiganj", "Muladi", "Wazirpur"
        ],
        "Bhola" => [
            "Bhola Sadar", "Burhanuddin", "Char Fasson", "Daulatkhan", "Lalmohan", "Manpura",
            "Tazumuddin"
        ],
        "Jhalokati" => [
            "Jhalokati Sadar", "Kathalia", "Nalchity", "Rajapur"
        ],
        "Patuakhali" => [
            "Bauphal", "Dashmina", "Dumki", "Galachipa", "Kalapara", "Mirzaganj",
            "Patuakhali Sadar", "Rangabali"
        ],
        "Pirojpur" => [
            "Bhandaria", "Indurkani", "Kawkhali", "Mathbaria", "Nazirpur", "Pirojpur Sadar",
            "Nesarabad"
        ],
        "Habiganj" => [
            "Ajmiriganj", "Bahubal", "Baniachong", "Chunarughat", "Habiganj Sadar", "Lakhai",
            "Madhabpur", "Nabiganj", "Shayestaganj"
        ],
        "Moulvibazar" => [
            "Barlekha", "Juri", "Kamalganj", "Kulaura", "Moulvibazar Sadar", "Rajnagar",
            "Sreemangal"
        ],
        "Sunamganj" => [
            "Bishwamvarpur", "Chhatak", "Dakshin Sunamganj (Shantiganj)", "Derai",
            "Dharamapasha", "Dowarabazar", "Jagannathpur", "Jamalganj", "Madhyanagar", "Shalla",
            "Sunamganj Sadar", "Tahirpur"
        ],
        "Sylhet" => [
            "Balaganj", "Beanibazar", "Bishwanath", "Companiganj", "Fenchuganj", "Golapganj",
            "Gowainghat", "Jaintiapur", "Kanaighat", "Osmaninagar", "Sylhet Sadar", "Zakiganj",
            "Dakshin Surma"
        ],
        "Dinajpur" => [
            "Birampur", "Birganj", "Biral", "Bochaganj", "Chirirbandar", "Phulbari", "Ghoraghat",
            "Hakimpur", "Kaharole", "Khansama", "Dinajpur Sadar", "Nawabganj", "Parbatipur"
        ],
        "Gaibandha" => [
            "Fulchhari", "Gaibandha Sadar", "Gobindaganj", "Palashbari", "Sadullapur", "Saghata",
            "Sundarganj"
        ],
        "Kurigram" => [
            "Bhurungamari", "Char Rajibpur", "Chilmari", "Fulbari", "Kurigram Sadar",
            "Nageshwari", "Rajarhat", "Raumari", "Ulipur"
        ],
        "Lalmonirhat" => [
            "Aditmari", "Hatibandha", "Kaliganj", "Lalmonirhat Sadar", "Patgram"
        ],
        "Nilphamari" => [
            "Dimla", "Domar", "Jaldhaka", "Kishoreganj", "Nilphamari Sadar", "Saidpur"
        ],
        "Panchagarh" => [
            "Atwari", "Boda", "Debiganj", "Panchagarh Sadar", "Tetulia"
        ],
        "Rangpur" => [
            "Badarganj", "Gangachara", "Kaunia", "Rangpur Sadar", "Mithapukur", "Pirgachha",
            "Pirganj", "Taraganj"
        ],
        "Thakurgaon" => [
            "Baliadangi", "Haripur", "Pirganj", "Ranishankail", "Thakurgaon Sadar"
        ],
        "Jamalpur" => [
            "Bakshiganj", "Dewanganj", "Islampur", "Jamalpur Sadar", "Madarganj", "Melandaha",
            "Sarishabari"
        ],
        "Mymensingh" => [
            "Bhaluka", "Dhobaura", "Fulbaria", "Gaffargaon", "Gauripur", "Haluaghat",
            "Ishwarganj", "Mymensingh Sadar", "Muktagachha", "Nandail", "Phulpur", "Trishal",
            "Tarakanda"
        ],
        "Netrokona" => [
            "Atpara", "Barhatta", "Durgapur", "Kalmakanda", "Kendua", "Khaliajuri", "Madan",
            "Mohanganj", "Netrokona Sadar", "Purbadhala"
        ],
        "Sherpur" => [
            "Jhenaigati", "Nakla", "Nalitabari", "Sherpur Sadar", "Sreebardi"
        ],
    ];

    public static function divisions() {
        return array_keys(self::$districts);
    }

    public static function isValid($division, $district, $upazila) {
        if (!isset(self::$districts[$division])) {
            return false;
        }
        if (!in_array($district, self::$districts[$division], true)) {
            return false;
        }
        return isset(self::$upazilas[$district])
            && in_array($upazila, self::$upazilas[$district], true);
    }
}
