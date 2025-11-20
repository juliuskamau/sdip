<?php  
    require_once('partials/header.php');
?>

<section class="top-banner">
    <img class="img-fluid" src="assets/images/news-events.jpg">
    <div class="page-titles">
        <h1>Reports</h1>
        <ul class="list-unstyled d-flex">
            <li><a href="index.php">Home</a></li>
            <li><a href="resources.php">Resources</a></li>
            <li>Reports</li>
        </ul>
    </div>
</section>

<section class="home-news news-page pb-0">
    <div class="container position-relative">

        <ul class="nav justify-content-center tab-menu">
            <li class="nav-item mx-3">
                <a class="nav-link" href="news-events.php">News</a>
            </li>
            <li class="nav-item mx-3">
                <a class="nav-link" href="events.php">Events</a>
            </li>
            <li class="nav-item mx-3">
                <a class="nav-link active" href="reports.php">Reports</a>
            </li>
        </ul>
        
    </div>
</section>

<section class="downlaods pt-0">
    <div class="container">
        <div class="row filters">
            <div class="filters-bx mr-auto col d-none">
                <div class="form-group">
                    <label>Resources Category</label>
                    <select id="selectorTwo" class="filters-location custom-select select-bx">
                        <option value="*">All Categories</option>
                        <option value=".publications">Publications</option>
                        <option value=".reports">Reports</option>
                        <option value=".tenders">Tenders</option>
                        <option value=".policies">Policies</option>
                    </select>
                </div>
            </div>
            <div class="filters-bx mr-auto col">
                <div class="form-group">
                    <label>Filter by Year</label>
                    <select id="selectorYear" class="filters-year custom-select select-bx">
                        <option value="*">Year</option>
                        <option value=".2025">2025</option>
                        <option value=".2024">2024</option>
                        <option value=".2023">2023</option>
                        <option value=".2022">2022</option>
                        <option value=".2021">2021</option>
                    </select>
                </div>
            </div>
            <div class="filters-bx mr-auto col">
                <div class="search-wrapper">
                    <label for="search-box">Search Keyword</label>
                    <input type="text" id="search-box" placeholder="Enter keywords...">
                </div>
            </div>
        </div>
        
        <div class="height-100">
            <div class="grid isotope row">

                <div class="col-md-3 pb-4 element-item 2023 publications" data-category="">
                    <div class="card">
                        <div class="img-wrapper">
                            <img class="img-fluid" src="assets/images/service-2.jpg">
                        </div>
                        <div class="card-body">
                            <h3 class="card-title"><a href="#" target="_blank">Publication 2023</a></h3> 
                        </div>
                        <div class="card-footer">
                            <a class="btn right-arrow" target="_blank" href="#"><span>View resource<i class="fa-solid fa-arrow-right ms-2"></i></span> </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 pb-4 element-item 2024 reports" data-category="">
                    <div class="card">
                        <div class="img-wrapper">
                            <img class="img-fluid" src="assets/images/service-3.png">
                        </div>
                        <div class="card-body">
                            <h3 class="card-title"><a href="#" target="_blank">Reports 2024</a></h3> 
                        </div>
                        <div class="card-footer">
                            <a class="btn right-arrow" target="_blank" href="#"><span>View resource<i class="fa-solid fa-arrow-right ms-2"></i></span> </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 pb-4 element-item 2025 policies" data-category="">
                    <div class="card">
                        <div class="img-wrapper">
                            <img class="img-fluid" src="assets/images/service6.png">
                        </div>
                        <div class="card-body">
                            <h3 class="card-title"><a href="#" target="_blank">Policies 2025</a></h3> 
                        </div>
                        <div class="card-footer">
                            <a class="btn right-arrow" target="_blank" href="#"><span>View resource<i class="fa-solid fa-arrow-right ms-2"></i></span> </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 pb-4 element-item 2025 tenders" data-category="">
                    <div class="card">
                        <div class="img-wrapper">
                            <img class="img-fluid" src="assets/images/sgr.jpg">
                        </div>
                        <div class="card-body">
                            <h3 class="card-title"><a href="#" target="_blank">Tender</a></h3> 
                        </div>
                        <div class="card-footer">
                            <a class="btn right-arrow" target="_blank" href="#"><span>View resource<i class="fa-solid fa-arrow-right ms-2"></i></span> </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

<script>
    jQuery(document).ready(function($) {
        var qsRegex;
        var buttonFilters = {};
        
        // Initialize Isotope
        var $grid = $('.grid').isotope({
            itemSelector: '.element-item',
            layoutMode: 'fitRows',
            filter: function() {
                var $this = $(this);
                var matchesAllFilters = true;
                
                // Check each active filter
                $.each(buttonFilters, function(filterGroup, filterValue) {
                    if (filterValue !== '*' && filterValue !== '') {
                        matchesAllFilters = matchesAllFilters && $this.hasClass(filterValue.replace('.', ''));
                    }
                });
                
                // Check search
                var searchResult = qsRegex ? $this.text().match(qsRegex) : true;
                return searchResult && matchesAllFilters;
            }
        });

        // Handle filter changes
        $('.filters-location, .filters-month, .filters-year').on('change', function() {
            var filterGroup = '';
            var filterValue = this.value;
            
            // Determine which filter group this belongs to
            if ($(this).hasClass('filters-year')) {
                filterGroup = 'year';
            } else if ($(this).hasClass('filters-month')) {
                filterGroup = 'month';
            } else if ($(this).hasClass('filters-location')) {
                filterGroup = 'category';
            }
            
            // Update the filter for this group
            buttonFilters[filterGroup] = filterValue;
            
            // Apply filters
            $grid.isotope();
        });

        // Search functionality
        var searchTimeout;
        $('#search-box').on('keyup', function() {
            var searchValue = $(this).val().trim();
            
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                qsRegex = searchValue ? new RegExp(searchValue, 'gi') : null;
                $grid.isotope();
            }, 300); // Debounce search for better performance
        });
        
        // Debug: Log available classes on page load
        console.log('Available filter classes:');
        $('.element-item').each(function() {
            console.log($(this).attr('class'));
        });
    });
</script>


<?php 
    require_once('partials/footer.php');
?>