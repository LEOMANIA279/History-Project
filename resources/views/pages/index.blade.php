@extends('layouts.app')
@section ('title', 'LETI')
@section ('content')
<div id="header-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100" src="img/carousel-1.jpg" alt="Image">
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                        <div class="p-3" style="max-width: 900px;">
                            <h5 class="text-white text-uppercase mb-3 animated slideInDown">Добро пожаловать в музей истории ЛЭТИ</h5>
                            <h1 class="display-1 text-white mb-md-4 animated zoomIn">Виртуальный тур по музею СПбГЭТУ «ЛЭТИ» </h1>
                            <a href="quote.html" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Начать тур</a>
                            <a href="{{route('museum')}}" class="btn btn-outline-light py-md-3 px-md-5 animated slideInRight">Подробнее о музее</a>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="img/carousel-2.jpg" alt="Image">
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                        <div class="p-3" style="max-width: 900px;">
                            <h5 class="text-white text-uppercase mb-3 animated slideInDown">Залы и экспонаты музея ЛЭТИ</h5>
                            <h1 class="display-1 text-white mb-md-4 animated zoomIn">От радио до микроэлектроники</h1>
                            <a href="quote.html" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Начать тур</a>
                            <a href="{{route('museum')}}" class="btn btn-outline-light py-md-3 px-md-5 animated slideInRight">Подробнее о музее</a>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#header-carousel"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
    <!-- Navbar & Carousel End -->


    <!-- Full Screen Search Start -->
    <div class="modal fade" id="searchModal" tabindex="-1">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content" style="background: rgba(9, 30, 62, .7);">
                <div class="modal-header border-0">
                    <button type="button" class="btn bg-white btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex align-items-center justify-content-center">
                    <div class="input-group" style="max-width: 600px;">
                        <input type="text" class="form-control bg-transparent border-primary p-3" placeholder="Type search keyword">
                        <button class="btn btn-primary px-4"><i class="bi bi-search"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Full Screen Search End -->


    <!-- Facts Start -->
    <div class="container-fluid facts py-5 pt-lg-0">
        <div class="container py-5 pt-lg-0">
            <div class="row gx-0">
                <div class="col-lg-4 wow zoomIn" data-wow-delay="0.1s">
                    <div class="bg-primary shadow d-flex align-items-center justify-content-center p-4" style="height: 150px;">
                        <div class="bg-white d-flex align-items-center justify-content-center rounded mb-2" style="width: 60px; height: 60px;">
                            <i class="fa fa-users text-primary"></i>
                        </div>
                        <div class="ps-4">
                            <h5 class="text-white mb-0">Экспонатов</h5>
                            <h1 class="text-white mb-0" data-toggle="counter-up">15000</h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow zoomIn" data-wow-delay="0.3s">
                    <div class="bg-light shadow d-flex align-items-center justify-content-center p-4" style="height: 150px;">
                        <div class="bg-primary d-flex align-items-center justify-content-center rounded mb-2" style="width: 60px; height: 60px;">
                            <i class="fa fa-check text-white"></i>
                        </div>
                        <div class="ps-4">
                            <h5 class="text-primary mb-0">Фото</h5>
                            <h1 class="mb-0" data-toggle="counter-up">8000</h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow zoomIn" data-wow-delay="0.6s">
                    <div class="bg-primary shadow d-flex align-items-center justify-content-center p-4" style="height: 150px;">
                        <div class="bg-white d-flex align-items-center justify-content-center rounded mb-2" style="width: 60px; height: 60px;">
                            <i class="fa fa-award text-primary"></i>
                        </div>
                        <div class="ps-4">
                            <h5 class="text-white mb-0">Туристов/год</h5>
                            <h1 class="text-white mb-0" data-toggle="counter-up">12000</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Facts Start -->


    <!-- About Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-7">
                    <div class="section-title position-relative pb-3 mb-5">
                        <h5 class="fw-bold text-primary text-uppercase">О НАС</h5>
                        <h1 class="mb-0">Лучший университетский музей с 135-летней историей</h1>
                    </div>
                    <p class="mb-4">Музей ЛЭТИ был основан в 1988 году. Здесь хранится история первого в Европе высшего электротехнического учебного заведения. Экспонаты рассказывают о развитии радиотехники, электроники и выдающихся учёных.</p>
                    <div class="row g-0 mb-3">
                        <div class="col-sm-6 wow zoomIn" data-wow-delay="0.2s">
                            <h5 class="mb-3"><i class="fa fa-check text-primary me-3"></i>Уникальные экспонаты</h5>
                            <h5 class="mb-3"><i class="fa fa-check text-primary me-3"></i>Интерактивные залы</h5>
                        </div>
                        <div class="col-sm-6 wow zoomIn" data-wow-delay="0.4s">
                            <h5 class="mb-3"><i class="fa fa-check text-primary me-3"></i>Экскурсии для групп</h5>
                            <h5 class="mb-3"><i class="fa fa-check text-primary me-3"></i>Вход бесплатный</h5>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-4 wow fadeIn" data-wow-delay="0.6s">
                        <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                            <i class="fa fa-phone-alt text-white"></i>
                        </div>
                        <div class="ps-4">
                            <h5 class="mb-2">Позвонить по вопросам экскурсии</h5>
                            <h4 class="text-primary mb-0">+7 (812) 234-35-53</h4>
                        </div>
                    </div>
                  
                </div>
                <div class="col-lg-5" style="min-height: 500px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100 rounded wow zoomIn" data-wow-delay="0.9s" src="img/about.jpg" style="object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Features Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
                
                <h1 class="mb-0">Узнайте историю электротехники в интерактивном формате</h1>
            </div>
            <div class="row g-5">
                <div class="col-lg-4">
                    <div class="row g-5">
                        <div class="col-12 wow zoomIn" data-wow-delay="0.2s">
                            <div class="bg-primary rounded d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fa fa-cubes text-white"></i>
                            </div>
                            <h4>Богатейшая коллекция</h4>
                            <p class="mb-0">Более 15 000 экспонатов: от первых радиоприёмников Попова до современных микросхем</p>
                        </div>
                        <div class="col-12 wow zoomIn" data-wow-delay="0.6s">
                            <div class="bg-primary rounded d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fa fa-award text-white"></i>
                            </div>
                            <h4>3D-туры по залам</h4>
                            <p class="mb-0">Осмотрите каждый зал онлайн с панорамами 360 градусов</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4  wow zoomIn" data-wow-delay="0.9s" style="min-height: 350px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100 rounded wow zoomIn" data-wow-delay="0.1s" src="img/feature.jpg" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="row g-5">
                        <div class="col-12 wow zoomIn" data-wow-delay="0.4s">
                            <div class="bg-primary rounded d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fa fa-users-cog text-white"></i>
                            </div>
                            <h4>Бесплатный вход</h4>
                            <p class="mb-0">Все виртуальные и очные экскурсии для студентов и гостей бесплатны</p>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Features Start -->


    <!-- Service Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
                <h5 class="fw-bold text-primary text-uppercase">НАШИ ПРОГРАММЫ ОБУЧЕНИЯ</h5>
                <h1 class="mb-0">Подготовка кадров высшей квалификации в ЛЭТИ</h1>
            </div>
            <div class="row g-5">
                <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.3s">
                    <div class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">
                        <div class="service-icon">
                            <i class="fa fa-shield-alt text-white"></i>
                        </div>
                        <h4 class="mb-3">Бакалавриат и специалитет</h4>
                        <p class="m-0">Фундаментальная подготовка по электронике, IT, радиотехнике и приборостроению. Срок обучения: 4–5 лет</p>
                        
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.6s">
                    <div class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">
                        <div class="service-icon">
                            <i class="fa fa-chart-pie text-white"></i>
                        </div>
                        <h4 class="mb-3">Магистратура</h4>
                        <p class="m-0">Углублённые знания и научно-исследовательская работа. Более 40 программ: от микроэлектроники до искусственного интеллекта</p>
                        
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.9s">
                    <div class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">
                        <div class="service-icon">
                            <i class="fa fa-code text-white"></i>
                        </div>
                        <h4 class="mb-3">Аспирантура и докторантура</h4>
                        <p class="m-0">Подготовка кадров высшей квалификации. Защита кандидатских и докторских диссертаций по техническим наукам</p>
                        <a class="btn btn-lg btn-primary rounded" href="">
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
               
            </div>
        </div>
    </div>
    <!-- Service End -->


<div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        
        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
            <h5 class="fw-bold text-primary text-uppercase">Карта университета</h5>
            <h1 class="mb-0">Интерактивный план кампуса</h1>
        </div>
        
        <div class="row g-5">
            
            <div class="col-lg-5 wow fadeInUp" data-wow-delay="0.3s">
                <div class="bg-white rounded shadow p-5 h-100 overflow-hidden">
                    
                    <div id="info-content-wrapper">
                        <h3 id="info-title" class="mb-4">Навигация</h3>
                        <p id="info-description">Кликните на любое подсвеченное здание на карте, чтобы узнать о нем подробнее.</p>
                        <a id="info-read-more" href="#" class="btn btn-primary mt-3 d-none">Читать подробней</a>
                    </div>
                    </div>
            </div>

            <div class="col-lg-7 wow fadeInUp" data-wow-delay="0.5s">
                <div class="bg-white rounded shadow p-3">
                    
                    <div id="campus-map-container" class="w-100" style="background: linear-gradient(135deg, #f5f5f5 0%, #e8e8e8 100%); border-radius: 8px; position: relative; overflow: hidden; aspect-ratio: 1507 / 1728;">
                        
                        <img src="img/campus-map.png" alt="Campus Map" class="w-100 h-100" style="object-fit: cover; position: absolute; top: 0; left: 0;">
                        
                        <svg viewBox="0 0 1507 1728" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 10;">

                            <path id="building-2" 
                                class="interactive-zone" 
                                d="M339.5 1455.5L635 1344V1311.5L630.5 1301.5L624.5 1281.5L594.5 1213L567 1223.5V1248L566 1253L570 1258.5L337 1345L322.5 1314L299.5 1322.5L297 1326L318 1380H310.5L306 1390L288 1397.5L302 1428L306 1437V1457L321 1451L322.5 1453H326H334L339.5 1455.5Z" />

                            <path id="building-D" 
                                class="interactive-zone" 
                                d="M635.5 1311.5V1337.5L646.5 1334.5L652.5 1337.5L760.5 1296L766.5 1284.5L764 1256.5L714 1124.5L680.5 1045.5L674.5 1042H664H656.5L651.5 1038.5L640.5 1042V1049L633 1053L630.5 1061L617 1065.5L620.5 1095L674.5 1232L630.5 1248.5V1282L625 1284.5L635.5 1311.5Z" />
 
                            <path id="building-7" 
                                class="interactive-zone" 
                                d="M677 882L649.5 896L646.5 898L627.5 871V864.5V841.5L660 818.5L639.5 793V767L674.5 748L703.5 787L747.5 762.5L770 793V818.5H765.5L736.5 837.5L756 864.5V888.5L747.5 894L747 898L745 902H739.5L721 910L700.5 884L698.5 877L695.5 871H690.5L684 874.5L677 882Z" />
                            
                            <path id="building-С" 
                                class="interactive-zone" 
                                d="M545.5 1142L419 1113V1078L407.5 1074L411 1062.5L423.5 1057L433 1026L451 1029L468.5 962L506 970L488.5 1037.5H497.5L494 1052L573.5 1068.5L576 1084.5L561.5 1125.5H551L545.5 1142Z" />
                            
                            <path id="building-1" 
                                class="interactive-zone" 
                                d="M226 1494L306 1465L303 1436.5L267 1357L187 1386.5L194 1409L180.5 1414L170.5 1407L187 1351L191.5 1341.5L195.5 1311L226 1317.5L228 1329.5L254.5 1334.5V1351L270.5 1353L277.5 1365H293.5L300 1357L297 1338.5L293.5 1324L323 1311L327.5 1320.5L335 1334.5L343 1314V1302.5V1280.5L323 1274L335 1236H339.5L359 1164.5V1144.5L362.5 1136.5L367 1132.5L376.5 1097H386.5L392.5 1085L389 1056V1047.5H395L402 1031L399 1005.5V1000L395 975.5L351.5 966L339.5 1005.5L228 978L225.5 966L209.5 962L204.5 969H196L184.5 1011.5V1025.5L191.5 1028.5L169 1118.5L164.5 1115.5L154.5 1153L145 1150L125.5 1228L137 1232L125.5 1269L133 1271.5L105 1371.5H95L80 1424.5L77.5 1463L80 1477.5H87V1481.5L91.5 1491.5L95 1498.5L99 1508.5L117 1526H122.5L128 1529.5L163 1518L168 1523.5L219 1504.5L226 1494Z" />
                            
                            <path id="building-3" 
                                class="interactive-zone" 
                                d="M907.5 759L912 767L1015 696H1018.5V693.5H1021.5L1024 691H1026H1030.5L1033.5 689.5L1036 673.5L1051 667L1135 792L1131 797.5L1144.5 795L1149.5 803L1215.5 777.5L1223.5 789.5L1221.5 823L1267.5 813L1271 783.5L1258.5 723.5L1215.5 729L1213 732.5V739.5L1206.5 741.5H1192.5L1188 735.5L1190 732.5V729L1138.5 645.5L1137 613.5L1088 540.5L1073 546.5L1011 449.5H1015L1025 438.5V433L1042.5 412L1040.5 379.5L984 345L958 384L959.5 409.5L969 416.5L963 425.5L910.5 454.5V458L906 461.5L904.5 485.5L914 497L931 485.5L1018.5 609L1007.5 615L997.5 609L877 684.5V710V716V726.5L902.5 761L907.5 759Z" />

                            <path id="building-4" 
                                class="interactive-zone" 
                                d="M918 367.5L905.5 381.5L875.5 362V357L824.5 317H822L817 320.5L789.5 300L788 273L801.5 254V250L812.5 239L817 240L832 223L861 244.5L856.5 251.5L910 291.5L915 286.5L948 310L946 322.5H948V333.5L946 334.5L940.5 340.5V345.5L939 348H935L936.5 350.5L931.5 357L928.5 355L925.5 358.5V363L922.5 367.5H918Z" />
                            
                            <path id="building-5" 
                                class="interactive-zone" 
                                d="M641.5 1010V1035V1036H649.5L653 1040H661.5H670.5L681.5 1043.5L692.5 1065L704.5 1059.5L707.5 1065L715 1063L720.5 1065L725 1063L731 1061V1058L733.5 1056.5L737 1058L739 1056.5V1055H742L744.5 1058L770 1047L775.5 1043.5L779.5 1037.5V1035.5L782 1033.5L786.5 1032L792 1035.5L799.5 1040L807.5 1031L813.5 1035.5L816.5 1033.5H820L828 1028.5L840.5 1024L844 1025.5L848 1024L850 1020.5L867 1015L870 1025.5H864.5L859 1028.5H854.5L844 1033.5L846.5 1040L844 1043.5L842.5 1052.5L848 1061L835 1067.5V1080L829.5 1083L823.5 1071.5L815 1075V1086.5L820 1093L795 1104L792 1124.5L806.5 1154L835 1143V1141.5L838.5 1139.5V1138H842.5V1134V1130H846.5L850 1134L881.5 1122.5L884.5 1128.5H891.5L926.5 1112L934 1122.5L867 1148.5L864.5 1152L867 1158L863.5 1161.5H862V1165L857 1167.5V1171.5L855 1175.5L857 1199L859 1206.5L862 1212H867L871 1217H876.5L881.5 1221.5H886.5L889.5 1226.5L903.5 1221.5L910.5 1217L987 1188.5H990L1006.5 1183L1013 1185.5L1025 1180.5V1175.5H1029.5L1307.5 1068L1309 1061L1311 1059.5V1054.5L1313.5 1050.5L1318 1048L1320 1013L1318 1005.5L1313.5 1002H1307.5L1300.5 995L1291.5 997L1286.5 991.5L1113.5 1055L1111.5 1043L1218 1000.5L1220 976.5L1208.5 951L1108.5 989H1105.5L1095 991.5L1091 980L1148.5 957.5L1152 959.5L1160 957L1161.5 953L1166 949.5L1168.5 925.5L1161.5 911.5L1152 916L1147.5 918L1146 919.5V928L1131.5 934.5L1130 938.5L1105.5 946.5L1104 943L1100.5 928L1102 913.5L1155.5 892L1160 895.5L1170.5 893.5L1174 877L1198.5 868.5L1200.5 865.5L1203.5 861.5L1207 860L1210 858.5H1214.5V835L1212 826L1220 823L1222.5 789L1214.5 777.5L1149 803.5L1142.5 793L1071.5 819L1059.5 794.5L1048 798.5L1046.5 828.5L993.5 847.5L981 822L969.5 825.5L967.5 857.5L913.5 878L907 866.5H899L877 825.5L869.5 831.5L865.5 825.5L832 835.5V873L846 897L783 921L683 959.5L681.5 962L684 970L681.5 976.5L673 979L657 951.5L637.5 961L635.5 996.5L643 1007.5L641.5 1010Z" />

                            <path id="building-6" 
                                class="interactive-zone" 
                                d="M337 470.5L374 493L410 465L420 455.5V451L450.5 424.5L447 355L415.5 337.5L407.5 341.5L339 298.5L415.5 230L412.5 157L349.5 122L315.5 151L299 142.5L165.5 256L168 269.5L144 290.5V364.5L183 384.5L187 381.5L337 467V470.5Z" />
                            
                            <path id="building-tp" 
                                class="interactive-zone" 
                                d="M875.5 493.5L834.5 520L822 516V500L793.5 476.5L743.5 407.5V382.5L786.5 359L816 394L818.5 378.5L850.5 359L881.5 397.5V418L850.5 436.5L875.5 470V493.5Z" />
                            
                            <path id="building-8" 
                                class="interactive-zone" 
                                d="M681.5 502L639 684.5L553.5 659L567.5 597.5L603 603.5L612 553.5L582.5 545.5L584 526L598.5 474.5L681.5 491.5V502Z" />
                                                        
                            <path id="building-p" 
                                class="interactive-zone" 
                                d="M787.5 332L771.5 351.5L745.5 336H742L727.5 325.5V320L711 313V294.5L725 276L738.5 282L739.5 286L752 290.5L751 295.5H754.5L761 299.5H766.5L787.5 311V332Z" />
                            
                            <path id="building-9" 
                                class="interactive-zone" 
                                d="M1306 532.5L1297.5 540.5H1292.5L1284 532.5L1285.5 528.5L1278.5 522.5L1276 524.5L1267.5 517.5V513.5L1263 509L1249.5 517.5L1225 492.5L1226 490L1236 482L1230.5 477.5L1229.5 478.5L1221.5 471L1223 468.5L1216.5 462H1213.5L1206 456.5L1209.5 398.5L1207.5 397.5V395.5L1209 393.5L1210.5 393V391.5L1209 390L1209.5 386.5L1236 369.5L1238 364L1240 362.5L1245.5 353.5L1252.5 350.5L1258 347.5L1260.5 343.5L1267.5 340.5L1282 334H1287L1294.5 328L1300 326L1306.5 327V324V319V315L1307.5 313L1310 314L1312.5 317L1314 319L1315 324L1318 327L1327 329.5L1341 343.5L1346.5 340.5L1354.5 347.5L1360.5 350L1379 377.5V383.5L1399 403L1398 407L1401 417L1398 422L1399 455H1401V474L1391.5 481H1389L1379 485V487.5L1370 493.5H1366L1327.5 516.5L1326 519.5L1318.5 526.5H1316H1313.5L1307.5 529.5L1306 532.5Z" />
                            
                            <path id="building-0" 
                                class="interactive-zone" 
                                d="M1025 1362.5L1107 1498L1156 1478.5V1473.5L1231 1443L1238.5 1450L1270.5 1436V1431L1267 1427L1343.5 1395.5L1347.5 1398L1394.5 1378L1396.5 1353.5L1394.5 1346L1396.5 1303.5L1399.5 1299L1312 1164.5L1030.5 1281.5V1290.5H1025L1030.5 1296.5L1028 1301L1030.5 1303.5L1028 1337.5L1025 1341V1362.5Z" />

                            


                        </svg>

                    </div>
                    
                </div>
            </div>
            
        </div>
        
    </div>
</div>
    <!-- Pricing Plan End -->


    <!-- Quote Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-7">
                    <div class="section-title position-relative pb-3 mb-5">
                        <h5 class="fw-bold text-primary text-uppercase">ЗАПИСЬ НА ЭКСКУРСИЮ</h5>
                        <h1 class="mb-0">Хотите посетить музей ЛЭТИ? Оставьте заявку</h1>
                    </div>
                    <div class="row gx-3">
                        <div class="col-sm-6 wow zoomIn" data-wow-delay="0.2s">
                            <h5 class="mb-4"><i class="fa fa-reply text-primary me-3"></i>Ответ в течение 24 часов

</h5>
                        </div>
                        <div class="col-sm-6 wow zoomIn" data-wow-delay="0.4s">
                            <h5 class="mb-4"><i class="fa fa-phone-alt text-primary me-3"></i>Бесплатный вход для всех</h5>
                        </div>
                    </div>
                    <p class="mb-4">Музей истории ЛЭТИ приглашает школьников, студентов и гостей города. Экскурсии проводятся по предварительной записи. Доступны очные и виртуальные туры на русском языке.</p>
                    <div class="d-flex align-items-center mt-2 wow zoomIn" data-wow-delay="0.6s">
                        <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                            <i class="fa fa-phone-alt text-white"></i>
                        </div>
                        <div class="ps-4">
                            <h5 class="mb-2">Телефон для справок</h5>
                            <h4 class="text-primary mb-0">+7 (812) 234-35-53</h4>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
    <!-- Quote End -->


    <!-- Testimonial Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="section-title text-center position-relative pb-3 mb-4 mx-auto" style="max-width: 600px;">
                <h5 class="fw-bold text-primary text-uppercase">ОТЗЫВЫ И ЦИТАТЫ</h5>
                <h1 class="mb-0">Что говорили основатели и первые преподаватели ЛЭТИ</h1>
            </div>
            <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.6s">
                <div class="testimonial-item bg-light my-4">
                    <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">
                        <img class="img-fluid rounded" src="img/testimonial-1.jpg" style="width: 60px; height: 60px;" >
                        <div class="ps-4">
                            <h4 class="text-primary mb-1">Александр Степанович Попов</h4>
                           
                        </div>
                    </div>
                    <div class="pt-4 pb-5 px-5">
                        Считается одним из пионеров в изобретении радиоприёмника. В 1895 году он продемонстрировал устройство для беспроводного обнаружения молний, заложив основу для технологии радио.
                    </div>
                </div>
                <div class="testimonial-item bg-light my-4">
                    <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">
                        <img class="img-fluid rounded" src="img/testimonial-2.jpg" style="width: 60px; height: 60px;" >
                        <div class="ps-4">
                            <h4 class="text-primary mb-1">Михаил Александрович Бонч-Бруевич</h4>
                           
                        </div>
                    </div>
                    <div class="pt-4 pb-5 px-5">
                       Специалист в области радиотехники и разработки вакуумных ламп. Построил одну из самых мощных радиостанций в мире в Москве и занимал должность заведующего кафедрой радиотехники в ЛЭТИ.
                    </div>
                </div>
                <div class="testimonial-item bg-light my-4">
                    <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">
                        <img class="img-fluid rounded" src="img/testimonial-3.jpg" style="width: 60px; height: 60px;" >
                        <div class="ps-4">
                            <h4 class="text-primary mb-1">Анатолий Шалыто</h4>
                
                        </div>
                    </div>
                    <div class="pt-4 pb-5 px-5">
                       Известен своими работами в области программирования на основе автоматов. Разработал методы и инструменты для программирования реактивных систем.
                    </div>
                </div>
                <div class="testimonial-item bg-light my-4">
                    <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">
                        <img class="img-fluid rounded" src="img/testimonial-4.jpg" style="width: 60px; height: 60px;" >
                        <div class="ps-4">
                            <h4 class="text-primary mb-1">Жорес Алфёров</h4>

                        </div>
                    </div>
                    <div class="pt-4 pb-5 px-5">
                     Физик и учёный, лауреат Нобелевской премии по физике 2000 года за разработку полупроводниковых гетероструктур для оптоэлектроники.
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->


    


    <!-- Blog Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
                <h5 class="fw-bold text-primary text-uppercase">Цифровой музей фотографий</h5>
            </div>
            <div class="row g-5">
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.3s">
                    <div class="blog-item bg-light rounded overflow-hidden">
                        <div class="blog-img position-relative overflow-hidden">
                            <img class="img-fluid" src="img/blog-1.jpg" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.3s">
                    <div class="blog-item bg-light rounded overflow-hidden">
                        <div class="blog-img position-relative overflow-hidden">
                            <img class="img-fluid" src="img/blog-2.jpg" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.3s">
                    <div class="blog-item bg-light rounded overflow-hidden">
                        <div class="blog-img position-relative overflow-hidden">
                            <img class="img-fluid" src="img/blog-3.jpg" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.3s">
                    <div class="blog-item bg-light rounded overflow-hidden">
                        <div class="blog-img position-relative overflow-hidden">
                            <img class="img-fluid" src="img/blog-4.jpg" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.3s">
                    <div class="blog-item bg-light rounded overflow-hidden">
                        <div class="blog-img position-relative overflow-hidden">
                            <img class="img-fluid" src="img/blog-5.jpg" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.3s">
                    <div class="blog-item bg-light rounded overflow-hidden">
                        <div class="blog-img position-relative overflow-hidden">
                            <img class="img-fluid" src="img/blog-6.jpg" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.3s">
                    <div class="blog-item bg-light rounded overflow-hidden">
                        <div class="blog-img position-relative overflow-hidden">
                            <img class="img-fluid" src="img/blog-7.jpg" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.3s">
                    <div class="blog-item bg-light rounded overflow-hidden">
                        <div class="blog-img position-relative overflow-hidden">
                            <img class="img-fluid" src="img/blog-8.jpg" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.3s">
                    <div class="blog-item bg-light rounded overflow-hidden">
                        <div class="blog-img position-relative overflow-hidden">
                            <img class="img-fluid" src="img/blog-9.jpg" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.3s">
                    <div class="blog-item bg-light rounded overflow-hidden">
                        <div class="blog-img position-relative overflow-hidden">
                            <img class="img-fluid" src="img/blog-10.jpg" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.3s">
                    <div class="blog-item bg-light rounded overflow-hidden">
                        <div class="blog-img position-relative overflow-hidden">
                            <img class="img-fluid" src="img/blog-11.jpg" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.3s">
                    <div class="blog-item bg-light rounded overflow-hidden">
                        <div class="blog-img position-relative overflow-hidden">
                            <img class="img-fluid" src="img/blog-12.jpg" alt="">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Blog Start -->


    
    @endsection

 