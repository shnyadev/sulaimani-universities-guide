-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 24, 2026 at 01:39 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uni_info_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Admissions'),
(4, 'Announcements'),
(2, 'Events'),
(3, 'Scholarships');

-- --------------------------------------------------------

--
-- Table structure for table `colleges`
--

CREATE TABLE `colleges` (
  `id` int(11) NOT NULL,
  `university_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `colleges`
--

INSERT INTO `colleges` (`id`, `university_id`, `name`) VALUES
(1, 1, 'Administration and Economics'),
(2, 1, 'Agricultural Engineering Sciences'),
(3, 1, 'Basic Education'),
(4, 1, 'Commerce'),
(5, 1, 'Dentistry'),
(6, 1, 'Education'),
(7, 1, 'Engineering'),
(8, 1, 'Enviromental Sciences'),
(9, 1, 'Fine Arts'),
(10, 1, 'Humanities'),
(11, 1, 'Humanities Education'),
(12, 1, 'Islamic Sciences'),
(13, 1, 'Languages'),
(14, 1, 'Law'),
(15, 1, 'Medicine'),
(16, 1, 'Nursing'),
(17, 1, 'National Security'),
(18, 2, 'College of Dentistry'),
(19, 2, 'College of Pharmacy'),
(20, 2, 'Department of Business Adminstration'),
(21, 2, 'Department of Computing and Informatics'),
(22, 2, 'Department of Engineering'),
(23, 2, 'Department of English'),
(24, 2, 'Department of Medical & Health Sciences'),
(25, 2, 'Department of Social Sciences and Law'),
(26, 2, 'Department of Mathematics and Natural Sciences'),
(27, 6, 'Dentistry'),
(28, 6, 'Pharmacy'),
(29, 6, 'Nursing'),
(30, 6, 'Engineering'),
(31, 6, 'Applied Science'),
(32, 6, 'Law'),
(33, 6, 'Administrative Sciences and Economics'),
(34, 6, 'Education');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `sent_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `majors`
--

CREATE TABLE `majors` (
  `id` int(11) NOT NULL,
  `college_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `degree_level` enum('Diploma','Bachelor','Master','PhD') NOT NULL,
  `duration_years` int(11) NOT NULL,
  `study_language` varchar(50) NOT NULL,
  `Description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `majors`
--

INSERT INTO `majors` (`id`, `college_id`, `name`, `degree_level`, `duration_years`, `study_language`, `Description`) VALUES
(1, 1, 'Statistics and Information', 'Bachelor', 4, 'Arabic and English', 'The particularity of the department is responsible for:\r\n\r\ndelivering a high-quality statistics program for our majors that prepare them for studying in a graduate program.\r\nplanning, implementing, and analyzing various statistics and information systems and current situation and development of the nation and society of economy.\r\ncontributing to the development of new statistical methodology to address substantive problems and to effectively serve the diverse educational needs of the students in the university through a variety of activities and programs.'),
(2, 1, 'Accounting', 'Bachelor', 4, 'Arabic and English', 'Since its inception, the department has been working on the development of its study plans, taking into account the integration of the decisions of these plans to ensure that the needs of the labor market are met. This department is able to compete and adapt to changes in the business environment, through its current study plan and following the issuance of new instructions by the Ministry of Higher Education and Scientific Research and Accounting and Auditing ethics. One of the most important features of the current study plan is to include a set of integrated courses that enable graduates to work in different accounting jobs.'),
(3, 1, 'Economics', 'Bachelor', 4, 'Arabic and English', 'It was opened in 1999-2000, and has 20 undergraduates until now.\r\nThe department of Economics is specified for studying and conducting research in the field of Economics at undergraduate and postgraduate levels.\r\nThe study program particularly devotes to general ideas of Economics, both microeconomics and macroeconomics, along with a political economy of the Middle East and the world.'),
(4, 1, 'Business Management', 'Bachelor', 4, 'Arabic and English', 'A particularity of our department is realized as a branch of humanities science and it concentrates mainly on the fundamentals of business administration science. It is more theoretical than practical, although some sites of placement are considered during summer courses. The students will be in the classroom for five days per week, which allows them to study and explore several materials and business topics. Management department is in cooperation with various local and global companies that employ our students within their program.\r\n\r\nAnother particularity of our department is that our programs are far from sensitive subject matter and do not carry any risky activities.'),
(5, 1, 'Marketing Management', 'Bachelor', 4, 'Arabic and English', 'The Marketing Management Department has an essential role in the operation of any private firm or public organization. The department of Marketing Management is one of the leading دepartments in both research and teaching excellence. Our department expands traditional views of marketing across a range of related disciplines to create novel insights and strategies within the field.'),
(6, 2, 'Industrial and Medicinal Plant Production', 'Bachelor', 4, 'English', 'The Department of Industrial and Medicinal Plant Production at the University of Sulaimani’s College of Agricultural Engineering Sciences—tagged “Cultivating Science … Harvesting Innovation” and taught in English under the Bologna Process and National Qualification Framework—aspires to be a leading national and international academic and research center in industrial and medicinal plant production, recognized for excellence in sustainable crop production, plant improvement, agricultural resource management, processing, and value-added utilization of plant resources. Its mission is to provide high-quality agricultural education that equips students with theoretical knowledge and practical skills in the identification, propagation, cultivation, improvement, harvesting, processing, conservation, and utilization of industrial and medicinal crops; to conduct innovative research addressing crop production, soil and water management, plant nutrition, breeding, genetic improvement, biotechnology, plant physiology, phytochemistry, post-harvest handling, and sustainable production systems; to develop climate-smart, environmentally responsible production systems; to support farmers and agricultural communities through extension services, technical training, and technology transfer; to promote agricultural entrepreneurship and value addition through plant-based products, processing, and small and medium-sized enterprises; and to strengthen national and international collaboration with universities, research institutions, industries, and stakeholders. Its five strategic goals—academic excellence, research and innovation, sustainable crop production and natural resource management, agricultural extension and economic development, and national and international collaboration—are pursued through curricula aligned with the Bologna Process, integrated classroom/laboratory/field training, experimental crop production, greenhouse and nursery activities, demonstrations, field visits, seminars, research-based and problem-based learning, internships, and graduation projects. Graduates are expected to demonstrate knowledge of crop taxonomy, morphology, biology, ecology, physiology, and agronomy; apply agricultural practices for propagation, cultivation, irrigation, nutrition, protection, harvesting, and post-harvest management; design sustainable production systems; apply breeding, biotechnology, and tissue culture techniques; use laboratory and analytical methods for plant identification and quality assessment; design and conduct experiments and interpret data; evaluate the economic potential and supply chains of industrial and medicinal crops; develop conservation strategies for plant genetic resources; communicate effectively with stakeholders; and demonstrate professional ethics, environmental responsibility, teamwork, problem-solving, entrepreneurship, and lifelong learning—preparing them to contribute to sustainable crop production, agricultural diversification, efficient resource management, rural development, crop improvement, post-harvest management, and value-added plant industries in Kurdistan and beyond.'),
(7, 2, 'Horticulture and Landscape Design', 'Bachelor', 4, 'English', 'The Horticulture Department of the College of Agricultural Engineering Sciences at the University of Sulaimani, is one of the essential departments of the college. This department works to teach and conduct research to develop and promote horticultural crop production (such as fruits, vegetables, and ornamental plants) for the benefit of farmers and consumers. The Horticulture Department is located in Sulaymaniyah Province, which has a semi-arid climate with hot, dry summers and cold, wet winters. The facilities at our department provide opportunities for research with various crops continuously throughout the year. Our department conducts pioneering research in fruit, vegetable production, ornamental plants, plant biotechnology, postharvest, plant pests’ management, landscape design, and other related fields. Our department offers a high-quality education for undergraduate and graduate (Bachelor degree, Diploma graduate, MSc., and PhD) students to provide them with the skills needed to be successful in their future careers.'),
(8, 2, 'Natural Resources', 'Bachelor', 4, 'English', 'The Department of Natural Resources was established in 2019 as a part of the College of Agricultural Engineering Sciences at the University of Sulaimani. Formally, this department was known as Soil and Water Sciences from 1995–2019. It was established to fill the gaps in the social requirements regarding different fields of natural resource specializations such as water resources, soil science, fishery, forestry, tourism, watershed management, and environmental sciences. The department consists of five laboratories for performing practical parts of the lectures, one lab for the postgraduate students, two halls for theoretical lectures, and one meteorological station, which is located outside the department building.'),
(9, 2, 'Animal Science', 'Bachelor', 4, 'English', 'Agricultural production is one of the important lines for the development of the agricultural sector and the infrastructure of any country. Agriculture is one of the main economic activities that contribute to the development of the national wealth and national security. Agriculture and animal husbandry play major roles in the economy of countries, especially developing ones, since achieving economic development requires increasing production to meet the needs of society as well as having a sustainable amount of crop production. This increase is necessary to cope with the growth in population in the developing countries that are known as population explosion. For such countries, it is agriculture that supplies most of their food, clothing as well as a source of income. About two-thirds of the population depends on agriculture, in support of this, economists almost unanimously agree that agricultural development is a necessary condition for economic growth. It is logical that the achievement of agricultural development objectives is closely linked to agricultural education, its adequacy and efficiency. That is why, upon the reopening of the University of Sulaimani in 1992, the College of Agricultural Engineering Sciences was one of the colleges that opened its doors to receive undergraduate students on November 15, 1992, to be exact. Moreover, Kurdistan Region is basically classified as an agricultural country with a vast area of arable land and adequate water resources. More than 50% of the Iraqi population works in the agriculture sector. Both cattle breeding and farming have always been important sectors of the region’s national product. Given political stability, Kurdistan can produce enough food to assure the food security of the region; therefore, training specialists in the field of agriculture is of vital importance for the region.\r\n\r\nThe Department of Animal Science prepares its students to get job opportunities in the public or private sectors such as animal breeding, food and fiber production, nutrition, animal agribusiness, animal behavior, and welfare. A semester of study in the Animal Science Department includes the following information: genetics, microbiology, animal behavior, general disease, nutrition, physiology, and reproduction. Courses in support areas, such as genetics, soils, marketing, legal aspects, and the environment, are also offered. All of these courses are essential for entering an animal science profession.'),
(10, 2, 'Food Science and Quality Control', 'Bachelor', 4, 'English & Kurdish', 'The Department of Food Science and Quality Control was established in 2004- 2005 as a part of the College of Agriculture. Dr. Rafiq Mohammedsalih Rashid played a significant role in introducing the idea of establishing the department.\r\nThe department was founded with the aim of providing education and research in the field of food science and technology, with a focus on ensuring the quality and safety of food products. Since its establishment, the Department of Food Science and Quality Control has worked towards achieving its objectives by offering undergraduate and postgraduate programs in food science and technology, conducting research in food safety and quality control, and providing technical assistance to the food industry. The department has also collaborated with local and international organizations to improve the quality and safety of food products in Kurdistan- Iraq.'),
(11, 2, 'Agrifood Marketing', 'Bachelor', 4, 'English', 'The Department of Agribusiness and Rural Development (henceforth ARD) was formed in 2012 by the merger of the Department of Agricultural Extension at the University of Suliamani. Due to the liberalization of international agricultural commerce and the advent of the Kurdistan region’s self-government, the study of ARD in Kurdistan as a new method is becoming of significance matter, apart from the agricultural extension and economics. The ARD department focuses on agribusiness, agricultural economics, food production, rural communities, natural resources, the environment, agricultural extension, and rural development.'),
(12, 2, 'Plant Protection', 'Bachelor', 4, 'English', 'The Plant Protection Department of the College of Agricultural Engineering Sciences at the University of Sulaimani, is one of the essential departments of the college. A plant protection department is an academic focused on the scientific study and management of pests, diseases, and other threats to crops and plants to ensure agricultural productivity and food security. These departments conduct research, develop and apply integrated pest management strategies, and train qualified personnel in areas like plant pathology, agricultural entomology, and sustainable farming practices. Their work involves a multidisciplinary approach, incorporating knowledge from biology, ecology, and environmental science to minimize crop loss and protect natural resources. Our department offers a high-quality education for undergraduate and graduate (Bachelor degree) students to provide them with the skills needed to be successful in their future careers.'),
(13, 22, 'Civil Engineering', 'Bachelor', 4, 'English', 'The Civil Engineering department at the University of Sulaimani is dedicated to offering high-quality undergraduate and graduate programs, fostering a sustainable civilization with a profound respect for people and the environment. Our graduates, equipped with essential engineering skills, are poised to take on leadership roles in diverse civil engineering areas, including structural engineering, green transportation, geotechnical engineering, water resources, wastewater engineering, sustainability, and management.\r\n\r\nOur journey began in the academic year 1996-1997, welcoming 29 registered students to embark on a four-year (BSc.) degree in Engineering Science. The department has since expanded to provide postgraduate studies leading to (MSc.) and (PhD.) degrees in Structural Engineering, with numerous students successfully earning their degrees in this field. Additionally, the department now offers a Diploma degree.\r\n\r\nIn line with our commitment to practical learning, students actively engage in laboratories, gaining hands-on experience in testing various construction materials such as cement, aggregates, concrete, soil, and steel, and exploring clean and wastewater treatments. This ensures our graduates are well-prepared for the challenges and responsibilities that await them in the field of civil engineering.\r\n\r\nJoin us in the Civil Engineering department, where education is not confined to textbooks but extends to practical applications, enabling our students to excel in their academic journey and beyond.\r\n\r\nTogether, let’s build a better future through the power of civil engineering.'),
(14, 22, 'Water Resource Engineering', 'Bachelor', 4, 'English', 'Water, an essential element for human existence, often requires engineered solutions to ensure its availability. Throughout history, the engineering of water has played a crucial role in sustaining civilizations, particularly those reliant on water resources. Water structures have served communities for thousands of years, witnessed in ancient civilizations such as Babylonia, Egypt, India, Persia, and the Far East. In the 21st century, water has gained prominence as a global resource, often referred to as “the next oil.”\r\n\r\nIn the Water Resources Engineering department, we offer two levels of academic studies. The undergraduate program spans four academic years, culminating in a Bachelor of Science (BSc.) degree in Water Resources Engineering. For those seeking an advanced education, our postgraduate program leads to a Master of Science (MSc.) degree in Water Resources Engineering, requiring two years of academic study.\r\n\r\nOur curriculum combines theoretical and practical courses, integrating the use of laboratories, computer applications, and modern engineering tools essential for real-world engineering practice. Through a comprehensive learning experience, students gain a strong foundation in the principles and applications of water resources engineering.\r\n\r\nJoin our department to explore the fascinating world of water resources engineering, contribute to the sustainable management of this vital resource, and positively impact society.'),
(15, 22, 'Computer Engineering', 'Bachelor', 4, 'English', 'Computer engineering is a discipline that embodies the science and technology of design, construction, implementation, and maintenance of software and hardware components of modern computing systems, computer-controlled equipment, and networks of intelligent devices. Computer engineering is solidly grounded in the theories and principles of computing, mathematics, and science. It applies these theories and principles to solve technical problems through the design of computing hardware, software, networks, and processes.\r\n\r\nAs modern issues arise, computer engineers are more involved in the design of computer-based systems to address specific application needs. Computer engineers work in most industries, including the computer, automobile, aerospace, telecommunications, power production, manufacturing, defense, and electronics. They design high-tech devices ranging from tiny microelectronic integrated-circuit chips, to powerful systems that utilize those chips, alongside efficient telecommunication systems that interconnect those systems. Computer engineers also work on distributed computing environments, local and wide area networks, wireless networks, internets, intranets and embedded computer systems such as in aircraft, spacecraft, and automobile control systems where they perform various functions. A wide array of complex technological systems, such as power generation and distribution systems and modern processing and manufacturing plants, rely on computer systems developed and designed by computer engineers.\r\n\r\nThe Computer Engineering Department offers courses and programs in the field of computer engineering. The department prepares students for successful careers in the field of computer engineering by providing them with a high-quality education that includes courses on subjects such as: Computer architecture, digital logic design, microprocessors and micro-controllers, operating systems, software engineering, computer networks, artificial intelligence, embedded systems, database design, database systems, cybersecurity, and technology innovation.'),
(16, 22, 'Electrical Engineering', 'Bachelor', 4, 'English', 'The Department of Electrical Engineering is a dynamic and forward-looking field that combines tradition with innovation. Our academic programs are continuously evolving to meet the ever-changing needs of the city and its industries. As students in our department, you will be the driving force behind tomorrow’s innovations, eagerly embracing new knowledge and ready to tackle the challenges that lie ahead.\r\n\r\nMany of our graduates have gone on to make significant contributions to the local industry, working in large factories and leading development companies. Their expertise and skills have helped shape the technological landscape of our region.\r\n\r\nEstablished in 1974, the Electrical Engineering department has a rich history, although it experienced a temporary closure in 1981 due to political reasons. However, in 2004, we proudly reopened the department and began accepting students once again. Our undergraduate program leads to a Bachelor of Science (BSc.) degree in Electrical Engineering, which is completed over four years of intensive study. The program is designed to provide students with a well-rounded education in all areas of electrical engineering, rather than specializing in a specific field. However, for those interested in specialization, we offer postgraduate studies in power, communications, and control.\r\n\r\nTo support our students’ learning journey, our department boasts 11 well-equipped laboratories covering various areas such as power, machines, communications, electronics, computers, and control. These laboratories are integral to our curriculum, offering hands-on experiences and practical applications of the theoretical concepts learned in class. In total, we offer 21 laboratory courses, providing extensive opportunities for experimentation and skill development.\r\n\r\nAs part of our commitment to international standards, all courses, textbooks, and lectures in our department are conducted in English. This ensures that our graduates are well-prepared to thrive in a globalized and interconnected world, with the ability to communicate and collaborate effectively in an international context.\r\n\r\nJoin us in the Department of Electrical Engineering, where tradition meets innovation, and become part of a vibrant community of learners and creators. Together, we will shape the future of the industry and make a lasting impact on our region.'),
(17, 22, 'Architecture engineering', 'Bachelor', 4, 'English', 'The Architecture Engineering department plays a crucial role in designing the buildings and spaces that shape our cities. Our program is tailored for talented students who have a passion for learning the art of building design, and integrating modern technology. We are committed to educating future generations of ethical professionals, creative designers, and knowledgeable citizens.\r\n\r\nEstablished in 1999 as part of the College of Engineering, our department focuses exclusively on Architecture Engineering. We offer two levels of academic studies:\r\n\r\nUndergraduate study (BSc.): A comprehensive five-year program that grants students a Bachelor’s degree in Architecture Engineering. This curriculum provides a solid foundation in both traditional and contemporary architectural principles.\r\n\r\nPostgraduate studies (MSc. and PhD): Our postgraduate programs offer advanced studies in various aspects and subjects of architecture. The Master’s program spans two years, while the Doctoral program requires four years of academic study. These programs delve deeper into specialized areas and contribute to the advancement of architectural knowledge.\r\n\r\nAdditionally, we now offer a one-year Diploma degree for individuals seeking to further their studies in the field.\r\n\r\nJoin us in the Architecture Engineering department as we shape the future of our built environment through innovative design, sustainable practices, and a deep understanding of architectural principles.'),
(18, 16, 'Nursing', 'Bachelor', 4, 'English', 'The College of Nursing is one of the medical colleges at the University of Sulaimani. It was established in 2000 and started registration for first-round students by 2001. Since then, the college has started preparing and graduating nursing students to provide patient care in different health care settings in the Kurdistan region, including hospitals and primary health care centers. Students at the college have acquired a range of theoretical information about modern nursing science.\r\n\r\nThere are several branches in our college, including:\r\n\r\nFundamentals of Nursing\r\n\r\nAdult Care Nursing\r\n\r\nPediatric Care Nursing\r\n\r\nMaternity and Neonate Nursing\r\n\r\nCommunity Health Nursing\r\n\r\nPsychiatric and Mental Health Nursing'),
(19, 15, 'Basic Medical Science', 'Bachelor', 4, 'English', 'The Department of Basic Medical Sciences is an integral academic department of the College of Medicine at the University of Sulaimani. The Department brings together the basic medical science disciplines that underpin the understanding of human health and disease and contribute to the integrated medical curriculum. It provides teaching for undergraduate medical students, particularly during the preclinical and early integrated stages of the curriculum, while also supporting postgraduate education and research under the supervision of its academic staff. Through integrated teaching, practical and laboratory-based learning, and scientific research, the Department aims to provide students with a strong foundation in biomedical sciences and prepare them for the clinical application of medical knowledge.'),
(20, 15, 'Clinical Science', 'Bachelor', 4, 'English', 'The department of clinical science is one of the major departments in the College of Medicine at the University of Sulaimania. It is newly established and comprises all the previous clinical departments in the college. The department target area is a phase 2 undergraduate students, which include stages 4th, 5th and 6th in the medical college. Besides, it involves the postgraduate study in different specialties and subspecialties. The department includes different medical, surgical, obstetric and gynecology, pediatric, psychiatric and community medicine specialties. It has over 143 teaching staffs which has a vast numbers of professors, assistant professors, PhD and MSCs.'),
(21, 9, 'Music', 'Bachelor', 4, 'English & Kurdish', 'The Department of Music (DMUS) was established in 2010; currently, it offers two specializations: music composition and performance. During the first two years of study, general materials such as playing the primary and secondary instruments, oral practice, Music Theory, Music History, statics, methodology, and Music Physiology will be studied. The three specialties will be studied in the final two years of the study. By the end of their studies, the Music Department awards bachelor’s degrees to its graduates.\r\n\r\nMusic Composition\r\n\r\nDuring the third and fourth years of composition study, students must prepare 30 minutes of scores for various media, such as solo instruments, piano music, chamber music, and orchestral music, as well as write a commentary about the scores with ten thousand to fifteen thousand scientific words. In terms of practice, the study program focuses on how to compose music and evaluate musical compositions. It is concerned with notations, styles, musical sketches, and the performance process. The curriculum theoretically investigates the following topics:\r\n\r\nThe process of making music in different ways and methods.\r\nComposing music at a standard level.\r\nNotation as a tool for working on and developing musical compositions, not just for writing them.\r\nStudying the old techniques of musical compositions (before the 20th century) and the new techniques (from the 20th century until now).\r\nresearching the balance between free music composition and the level of the audience.\r\nSought to write specific compositions for Kurdish solo instruments and musical groups, with the benefit of techniques from European contemporary music.\r\n\r\nPerformance\r\n\r\nPerformance studies begin in the third year and include a variety of European instruments such as violin, viola, cello, counter bass, flute, oboe, bassoon, guitar, and a variety of Kurdish traditional instruments such as Kamāncha, oad, and santur, etc. At the end of the study, the student must submit a 30-minute concert based on scientific research as well as ten thousand to fifteen thousand words about the pieces in his or her concert. The study curriculum prepares students to play their instruments at a standard level, allowing them to perform concerts and teach their instrument in the future. In terms of theory, the program investigates the following topics:\r\n\r\nWhat is the musical performance?\r\nExperience and the process of the performance.\r\nPerformance as a tool for interaction.\r\nWho are the performers?\r\nThe function of performance in society.\r\nMusical performances in the political and social spheres.'),
(22, 9, 'Plastic Art', 'Bachelor', 4, 'English & Kurdish', 'The Department of Plastic Art (DPAR) was the first department established when the College of Fine Arts was founded in 1998–1999. Initially, this department was divided into three distinct branches (painting, sculpture, and ceramics). Currently, it has four majors: painting, sculpture, ceramics, and graphic design. Since the opening of higher education in our department in the academic year 2004-2005 until the present, 22 master’s degrees and seven doctorates have been obtained. Expert professors in lower and central Iraqi universities, especially the College of Fine Arts of Baghdad University, were invited to teach, supervise, and discuss master’s and doctoral dissertations. At present, our department boasts a team of highly qualified staff, including 13 individuals who have completed their studies abroad and hold advanced degrees such as PhDs and Masters. In addition, during the four years of study, general subjects such as drawing, color, sculpture, graphics design, ceramics, studio, art history, aesthetics, methodology, Kurdology, and the fourth year of research on his practical project are covered.'),
(23, 9, 'Filmmaking', 'Bachelor', 4, 'English & Kurdish', 'The Department of Filmmaking in the College of Fine Arts was established in the academic year 2016–2017 and started recruiting students under the guidance of a number of teachers specializing in filmmaking. The first year of study is comprehensive and includes five basic subjects along with the required university courses as a way to introduce students to various fields of filmmaking. The filmmaking department teaches students how to express themselves through moving images and sound. In the department, we foster an environment in which students can become creative practitioners by exploring filmmaking and its possibilities as an expressive medium through inquiry and independent thinking. Students are introduced to self-directed learning, research, and technical skills, contextualize their practice work, engage with different filmmaking approaches from the beginning of their studies, and then develop a different attitude toward filmmaking through factual, fiction, and experimental films. Working across practices, subjects, and roles, students discover their individual strengths in roles such as director, editor, cinematographer, sound designer, producer, and actor.'),
(24, 9, 'Graphic Design', 'Bachelor', 4, 'English', 'In Graphic Design department, you’ll be mentored by our professional staff with academic years of graphic design experience, working practically and studying theoretically to learn and use the visual currency that defines our contemporary world.\r\n\r\nInitially the department of Graphic Design established in 2023, by an international cooperative based on a partnership with University of Bremen / Germany, the department cooperates intensively with the mentioned Academy institution to get advantage of involving the foreign professional staff to be in direct communication, training at the University of Sulaimani campus through the academic years of the study, it is worth mentioning the active role of DAAD organisation for the international exchange of students and researchers to support and funding the academic project of stablishing the department in Kurdistan region of Iraq.'),
(25, 18, 'Dentistry', 'Bachelor', 5, 'English', 'The College of Dentistry at the American University of Iraq, Sulaimani (AUIS) proudly offers a comprehensive 10-semester, 5-year Bachelor’s degree in Dental Surgery (BDS) program that stands at the forefront of dental education. This program is meticulously crafted to incorporate the latest innovations and cutting-edge technologies within the dental field. The curriculum reflects the commitment of skilled professionals in dentistry to provide students with the most up-to-date and relevant knowledge. At AUIS, students benefit from an immersive educational experience facilitated by state-of-the-art equipment in all dental clinics and labs. These facilities showcase a diverse array of technologies sourced from various branches of dentistry, ensuring that students are well-versed in the tools and techniques shaping the future of dental practice.\r\n\r\nThe academic staff comprises both local and international experts, each specializing in different branches of dentistry and other related scientific fields. Possessing the highest academic expertise, these instructors are dedicated to guiding students through every step of their educational and practical journey, fostering an environment of learning and excellence. The College\'s mission is to enhance the quality of dental practice in the Kurdistan region of Iraq and Iraq as a whole. It seeks to advance research locally, addressing both strengths and weaknesses in dentistry within our region. The College will confer a Bachelor’s degree in Dental Surgery (BDS), with the first cohort having begun in the spring of 2023.'),
(26, 19, 'Pharmacy', 'Bachelor', 4, 'English', 'The AUIS College of Pharmacy is a newly established educational institute. It delivers innovative education tools to comply with modern American and European learning styles. Students will enjoy integrated learning and practice pharmacy placements at early program enrollment. The program awards a Bachelor Science of Pharmacy after completing the necessary credits in pharmaceutical sciences. The curriculum utilizes current innovative and critical pharmaceutical technologies, including artificial intelligence, pharmacometrics, pharmacogenomics, biotechnology, and clinical pharmacy. The adopted curriculum complies with Kurdistan and Iraqi Higher Education standards.'),
(27, 20, 'Business Administration', 'Bachelor', 4, 'English', 'The Bachelor of Science in Business Administration at AUIS offers students a comprehensive program taught by international faculty who bring a variety of experiences into the classroom. Graduates will be equipped with tools that will help them to excel in private sector enterprises. Discipline-specific knowledge covered in this major includes:  \r\n\r\nAccounting\r\nEconomics\r\nEntrepreneurship\r\nFinance\r\nLaw & Ethics\r\nManagement\r\nMarketing\r\nQuantitative Analysis\r\n \r\nThese areas are augmented with various courses in the subjects listed above. Throughout the curriculum, an emphasis is placed on critical thinking and problem solving that will enable students to add value in a variety of commercial settings. This comprehensive blend of skills will prepare students for an array of careers in commerce.'),
(28, 20, 'Human Resources Management (HRM)', 'Bachelor', 4, 'English', 'Today’s business climate and organizations demand individuals who are equipped to manage human capital effectively. The Bachelor of Science in Human Resources Management (HRM) at AUIS is a four-year undergraduate degree program that provides students comprehensive coursework and experiential education in HRM. Students start this degree after completing their academic preparatory program for English.\r\n\r\n\r\nThe HRM curriculum, reflecting modern curricula in the U.S., blends contemporary knowledge with advanced concepts to deliver a cutting-edge program. The students will be educated to work and excel in a variety of work settings, including private corporations, government, educational settings, or self-employment.\r\n\r\n\r\nThe curriculum provides an academically rigorous program that integrates theory and practice. Throughout the curriculum, an emphasis is placed on critical thinking and problem solving that will enable students to add value in a variety of organizational settings. This comprehensive blend of skills will produce high-quality experts for an array of careers in business and non-business organizations. HRM major students will also be prepared for admissions to graduate programs in HRM.'),
(29, 20, 'Digital Marketing and Social Media (DMSM)', 'Bachelor', 4, 'English', 'Within the broader field of marketing, there are vast opportunities through social media and digital platforms in today’s world. While general marketing degrees continue to offer excellent career opportunities, the marketing industry exhibits an increased demand for specific digital skills. The Bachelor of Science in Digital Marketing and Social Media (DMSM) at AUIS provides a specialist degree in the field that will experience the strongest future growth in the area of marketing.\r\n\r\n\r\nStudents after completing their academic preparatory program for English can choose this four-year undergraduate degree program that provides students comprehensive coursework and experiential education in digital marketing and social media. The program will prepare students for careers in business and non-business organizations that increasingly use digital channels such as social media, e-commerce portals, and mobile apps in their operations.\r\n\r\n\r\nThe academically rigorous curriculum of the DMSM, following current leading-edge U.S. curricula, integrates theory and practice, and combines fields such as business, communications, and technology with marketing. It aims to develop exemplary digital marketing and social media experts in the region. The theoretical and methodological foundations will prepare students to advance in their careers as well as prepare them for access to advanced degrees in marketing or related fields.'),
(30, 20, 'Master of Business Administration', 'Bachelor', 4, 'English', 'The Executive Master of Business Administration (MBA) program at American University of Iraq, Sulaimani (AUIS) is a one-of-a-kind program for professionals and recent graduates looking to strengthen their business skills and improve their career opportunities. This an American-style graduate studies program in Business that offers a professional degree in 20 months.  The MBA curriculum is taught by faculty members with international education and experience, who are committed to excellence in their professions.\r\n\r\nOur MBA program allows students to customize their own experience. AUIS program offers rigor and flexibility, with a foundation of broad management skills in the core and an array of electives and specializations to help develop one or more areas of expertise. AUIS students build a strong foundation in every key business discipline as well as deeper expertise in areas critical to their success. In addition to the general MBA, students can now pursue an MBA with specializations in Leadership, Project Management, Finance, HR and Marketing. \r\nThe AUIS MBA has also been through a recent restructuring to meet the needs of working professionals seeking to expand their knowledge in their businesses and professional field.\r\nThe MBA program offers flexible evening and weekend classes so that students with demanding professional careers can still learn advanced business management and leadership skills. Each of the program’s 17 courses is taught over the course of a month, for a total of five days, distributed over two weekends: Thursday/Friday/Saturday and Friday/Saturday. In such a way working professionals can study with minimum disruption to their existing careers.'),
(31, 22, 'Civil Engineering', 'Bachelor', 4, 'English', 'The Civil Engineering program at AUIS offers a comprehensive curriculum covering principles of infrastructure design, construction, and maintenance. Students learn about structural engineering, transportation systems, water resources, and environmental concepts. Through hands-on projects, they address pressing challenges such as urbanization and sustainable development.'),
(32, 23, 'English - Literature', 'Bachelor', 4, 'English', 'The Bachelor of Arts in English Literature provides students with an opportunity to read and think deeply about a range of literature written in the English language, not just as critics and theoreticians, but also as educators. Not only will students explore and enjoy various texts, they will develop powerful analytical and theoretical tools that can help prepare them for a variety of careers. Moving out from a foundation in the discipline, students will begin to understand English literature and language through electives, guided in their choices by a designated faculty adviser. The program offers an array of elective courses in creative writing, translation, journalism, and drama, as well as literature. Finally, students will write a senior thesis, which may take the form of an investigation of a critical topic or a creative writing project. All theses are approved and directed by a member of the English faculty. English majors can become publishers, copywriters, critics, editors, authors and teachers.'),
(33, 23, 'English - Journalism', 'Bachelor', 4, 'English', 'Students who choose the English Journalism major will acquire dexterity in traditional and emerging media. All good writers begin as good readers: student journalists will steep themselves in literature so that they may begin to intuitively understand the standards to which they aspire. Our program emphasizes individual field-work as a primary vehicle, allowing students to cultivate their own interests as they learn all the necessary skills. The English Journalism major balances theory with practice.'),
(34, 23, 'Translation', 'Bachelor', 4, 'English', 'The Translation major equips students with the knowledge, theory, linguistic literacy, and practical skills that are essential for professional translators, through the study of languages, linguistics, culture, writing-genres, and practical translation skills. \r\n\r\nGraduates from the AUIS Translation program will be able to translate between English and their native language at a certifiable level, as well as have the opportunity to study other languages. In addition to required courses in translation technique and linguistics, students will take a wide range of electives that include the opportunity to study writing, literature, and other complex forms of language use, ensuring that they develop the linguistic and cultural competence to deal with texts of any genre in a wide range of settings. The degree will also include practical translation work with local businesses or institutions, so that graduates will emerge with career-relevant experience. AUIS Translation graduates will be ethical and competent translators and interpreters, demonstrating integrity and professionalism. They will be immediately certifiable as professional translators within Iraq, and will be well-prepared for international certification. . \r\n\r\nGraduates may pursue careers as full time translators, or may, thanks to the breadth of AUIS’s liberal arts educational model, find themselves in any one of the many careers where quick, accurate, culturally-competent translation is important to the employer’s success. They will have particularly direct access to international labor markets and many will find work bridging national and cultural borders.'),
(35, 27, 'Dentistry', 'Bachelor', 4, 'English', 'Faculty of Dentistry as part of the Tishk International University ranked #1 private university in Iraq, has consistently maintained the highest quality of dental education since its founding in 2008.'),
(36, 28, 'Information Technology', 'Bachelor', 4, 'English', '');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `body` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `published_at` datetime NOT NULL DEFAULT current_timestamp(),
  `categories_id` int(11) NOT NULL,
  `university_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title`, `body`, `image`, `published_at`, `categories_id`, `university_id`) VALUES
(1, 'A workshop on : “Envisioning SU 2050 Scenario Building”', 'A workshop on : “Envisioning SU 2050 Scenario Building”\r\n\r\nA two-day workshop will be held on July 27th and 28th by University of Sulaimani in cooperation with Zahawi Center for Intellectual Studies facilitated by Dr Abdulwahed Jalal. Representatives of both entities will give their words during the opening speech followed a number of sessions to exchange and elaborate the view and plans of both sides.\r\nDuring the workshop, the future vision of the university of Sulaimani will be shared in addition to its unique strengths, values and aspirations for a more strategic guidance and development in the future. The university policies and actions, academic programs, research and student support services will be reviewed in addition to a careful speculation of the university infrastructure to set some possible roadmaps and strategies for further development.', 'news_20261223_d34c74d9c823.jpg', '2026-12-23 22:41:00', 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `universities`
--

CREATE TABLE `universities` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `type` enum('public','private') NOT NULL,
  `address` varchar(255) NOT NULL,
  `website` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `established_year` int(10) NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='haven''t added uni_contacts yet';

--
-- Dumping data for table `universities`
--

INSERT INTO `universities` (`id`, `name`, `type`, `address`, `website`, `image`, `established_year`, `latitude`, `longitude`) VALUES
(1, 'University of Sulaimani', 'public', 'University of Sulaimani Kirkuk Road, Sulaimani Kurdistan Region, Iraq', 'https://univsul.edu.iq/en/', 'uos_logo.png', 1968, 35.5765151, 45.3599311),
(2, 'American University of Iraq-Sulaimani', 'private', 'American University of Iraq, Sulaimani (AUIS) \r\nSulaimani - Kirkuk Road, Sulaimani 46001, Iraq', 'https://auis.edu.krd/', 'auis_logo.png', 2007, 35.5727753, 45.3534665),
(3, 'Komar University of Science and Technology', 'private', 'Sarchinar-Qularaise District, Sulaymania City, Kurdistan Region- Iraq.', 'https://komar.edu.iq/en/', 'komar_logo.png', 2009, 35.5935709, 45.3615788),
(4, 'Cihan University of Sulaimaniya', 'private', 'Cihan University – Sulaimaniya campus 46001, Sulaimaniya, Kurdistan Region, Iraq.', 'https://sulicihan.edu.krd/', 'cihan_logo.png', 2011, 35.5283338, 45.4171287),
(5, 'Sulaimani Polytechnic University', 'public', 'Wrme Street 327/76, Qrga, Sulaymaniyah, Kurdistan Region, Iraq', 'https://spu.edu.iq/en/', 'spu_logo.png', 1996, 35.5369673, 45.4687890),
(6, 'Tishk International University Sulaimani', 'private', 'Qularaisi , Sulaimani.', 'https://sul.tiu.edu.iq/', 'tishk_logo.png', 2014, 35.5844296, 45.3564944),
(7, 'Kurdsat Internation University', 'private', 'Kurdsat International University, Opposite to Goizha City, Sulaymaneyah, Kurdistan, Iraq', 'https://kiu.university/', 'kiu_logo.png', 2018, 35.5598498, 45.4748190),
(9, 'British International University', 'private', 'British International University\r\nSarchnar, Sulaymaniyah\r\nKurdistan Region, Iraq', 'https://biusul.com/', 'biu_logo.png', 2011, 35.5778854, 45.3938569),
(10, 'University College of Goizha', 'private', 'sulaimani - 30 metri - shari xawnekan', 'https://uog.edu.iq/', 'goizha_logo.jpg', 2018, 35.5566247, 45.4608158),
(11, 'Azmar International University', 'private', 'Azmar University, Beside to Titanic Hotel, Malik Mahmood Ring Road, 46001 Sulaymaneyah, Iraq', 'https://azmaruniversity.com/', 'aiu_logo.png', 2003, 35.5438235, 45.4197210),
(12, 'University Of Human Development', 'private', 'GFHW+MMX, Sulaymaniyah, Sulaymaniyah Governorate', 'https://www.uhd.edu.iq/', 'uhd_logo.png', 2008, 35.5292310, 45.4967207),
(13, 'Chwarta International University', 'private', 'Near to New Chwarchra\r\n46001 Sulaymaneyah\r\nKurdistan Region, Iraq', 'https://ciuedu.university/', 'ciu_logo.png', 2002, 35.5357186, 45.4017477);

-- --------------------------------------------------------

--
-- Table structure for table `university_contact`
--

CREATE TABLE `university_contact` (
  `id` int(11) NOT NULL,
  `university_id` int(11) NOT NULL,
  `type` enum('phone','email') NOT NULL,
  `value` varchar(150) NOT NULL,
  `label` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `university_contact`
--

INSERT INTO `university_contact` (`id`, `university_id`, `type`, `value`, `label`) VALUES
(1, 1, 'email', 'info@univsul.edu.iq', 'General Inquiries');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name_unique` (`name`);

--
-- Indexes for table `colleges`
--
ALTER TABLE `colleges`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_college_universities` (`university_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `majors`
--
ALTER TABLE `majors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_colleges_majors` (`college_id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_news_categories` (`categories_id`),
  ADD KEY `fk_news_universities` (`university_id`);

--
-- Indexes for table `universities`
--
ALTER TABLE `universities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `university_contact`
--
ALTER TABLE `university_contact`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_university_contact` (`university_id`,`type`,`value`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `colleges`
--
ALTER TABLE `colleges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `majors`
--
ALTER TABLE `majors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `universities`
--
ALTER TABLE `universities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `university_contact`
--
ALTER TABLE `university_contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `colleges`
--
ALTER TABLE `colleges`
  ADD CONSTRAINT `fk_college_universities` FOREIGN KEY (`university_id`) REFERENCES `universities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `majors`
--
ALTER TABLE `majors`
  ADD CONSTRAINT `fk_colleges_majors` FOREIGN KEY (`college_id`) REFERENCES `colleges` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `news`
--
ALTER TABLE `news`
  ADD CONSTRAINT `fk_news_categories` FOREIGN KEY (`categories_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_news_universities` FOREIGN KEY (`university_id`) REFERENCES `universities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `university_contact`
--
ALTER TABLE `university_contact`
  ADD CONSTRAINT `fk_university_contact` FOREIGN KEY (`university_id`) REFERENCES `universities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
