<?php  
    require_once('partials/header.php');
?>

<section class="top-banner">
    <img class="img-fluid" src="assets/images/invest-in-kenya.jpg">
    <div class="page-titles">
        <h1>Invest in Kenya</h1>
        <ul class="list-unstyled d-flex">
            <li><a href="index.php">Home</a></li>
            <li>Invest in Kenya</li>
        </ul>
    </div>
</section>

<section class="center-titles container py-5">
    <div class="titles">
        <h2>Why Invest in Kenya</h2>
        <p>Investing in Kenya's manufacturing sector offers a strategic entry point into a dynamic and growing market, supported by a stable economic environment, government commitment to industrialization, abundant resources, and a focus on sustainability. These factors collectively position Kenya as an attractive destination for investors seeking long-term success in the manufacturing industry.</p>
    </div>
</section>

<section class="left-tabs">
    <div class="width-80 shadow-sm">
    <div class="row">
        <div class="col-md-3 border-end p-0 bg-light">
            <!-- Tabs Nav -->
            <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                <button class="nav-link active" id="tab-1" data-bs-toggle="pill" data-bs-target="#content-1" type="button" role="tab" aria-controls="content-1" aria-selected="true">
                Investment Attraction
                </button>
                <button class="nav-link" id="tab-2" data-bs-toggle="pill" data-bs-target="#content-2" type="button" role="tab" aria-controls="content-2" aria-selected="false">
                Why Invest in Kenya
                </button>
                <button class="nav-link" id="tab-3" data-bs-toggle="pill" data-bs-target="#content-3" type="button" role="tab" aria-controls="content-3" aria-selected="false">
                Investment Opportunities
                </button>
                <button class="nav-link" id="tab-4" data-bs-toggle="pill" data-bs-target="#content-4" type="button" role="tab" aria-controls="content-4" aria-selected="false">
                Investment Enablement
                </button>
            </div>
        </div>

        <div class="col-md-9">
            <!-- Tabs Content -->
            <div class="tab-content p-4 " id="v-pills-tabContent">
                <div class="tab-pane fade show active" id="content-1" role="tabpanel" aria-labelledby="tab-1">
                    <div class="content">
                        <p>Kenya is Strategically Located as a Regional Financial, Communication, and Transportation Hub; it has a well-developed Social and Physical Infrastructure and a fully liberalized economy. It has preferential market access within the region, European Union (EU), USA, and Asia that will generally create a market for locally produced goods for both local and international markets. The government emphasizes increasing Foreign Direct Investments by providing an environment that attracts investors which includes; financial incentives, friendly economic policies; commitment to lowering the cost of doing business, Raw materials and labor, improved technology, political stability (that is, political stability of the country and political stability of neighboring country).</p>
                        <ul class="tick">
                            <li>
                                <h3>Attraction through conducive Business Environment</h3>
                                <p>Kenya has the strongest industrial base in the East Africa region and has been successful in attracting major exporters and investors, with many companies establishing local and regional operations to take advantage of Kenya's strategic location.</p>
                            </li>
                            <li>
                                <h3>Attraction through Bankable investment products</h3>
                                <p>Kenya is a land of unlimited possibilities and its strong growth prospects are supported by an emerging middle class and an increasing appetite for high-value good and services. Sectors to invest in Kenya include; Health care, Education, Energy, Financial Services, Communication, Technology and Agriculture</p>
                            </li>
                            <li>
                                <h3>Investment attraction through aggressive marketing</h3>
                                <p>The government has been marketing the country as a leading investment destination around the world by disseminating vital investment information about the country in order to entice prospective investors.</p>
                            </li>
                        </ul>
                    
                    </div>
                </div>
                <div class="tab-pane fade" id="content-2" role="tabpanel" aria-labelledby="tab-2">
                    <h4>Why Invest in Kenya</h4>
                </div>
                <div class="tab-pane fade" id="content-3" role="tabpanel" aria-labelledby="tab-3">
                    <h4>Investment Opportunities</h4>
                </div>
                <div class="tab-pane fade" id="content-4" role="tabpanel" aria-labelledby="tab-4">
                    <h4>Investment Enablement</h4>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>

<section class="infrastructure">
    <div class="container position-relative">
        <div class="titles">
            <h3 class="sub-title"><i class="fa-solid fa-gear me-2"></i> Infrastructure</h3>
            <h2 class="title">Business Support infrastructure in Kenya</h2>
        </div>
        <div class="directions">
            <a class="btn right-arrow" href="#">View All <i class="fa-solid fa-arrow-right ms-2"></i></a>
            <div class="carousel-nav">
                <button class="carousel-prev" aria-label="Previous Slide">&#8592;</button>
                <button class="carousel-next" aria-label="Next Slide">&#8594;</button>
            </div>
        </div>

        <div class="owl-carousel infrastructure-carousel owl-theme">
            <div class="item">
                <div class="card">
                    <div class="card-img">
                        <img class="img-fluid" src="assets/images/sgr.jpg">
                    </div>
                    <div class="card-body">
                        <h2 class="card-title">Konza Technopolis (KONZA)</h2>
                        <p class="card-text">A World-Class City powered by Tech</p>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="card">
                    <div class="card-img">
                        <img class="img-fluid" src="assets/images/express.jpg">
                    </div>
                    <div class="card-body">
                        <h2 class="card-title">Nairobi Express Way</h2>
                        <p class="card-text">Easing Traffic, Seamless Access to JKIA</p>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="card">
                    <div class="card-img">
                        <img class="img-fluid" src="assets/images/containers.jpg">
                    </div>
                    <div class="card-body">
                        <h2 class="card-title">Mombasa Port</h2>
                        <p class="card-text">Gateway to the Rest of Africa</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<?php 
    require_once('partials/footer.php');
?>