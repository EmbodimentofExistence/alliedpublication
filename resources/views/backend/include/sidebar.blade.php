<body>
    <div class="menu-height">
        <div class="menu-btn">
            <i class="fas fa-bars"></i>
        </div>
    </div>


    <div class="side-bar">

        <header>

            <div class="close-btn">

                <i class="fas fa-times"></i>
            </div>


        </header>
        <div class="menu">
            <div class="item"><a href="#"><i class="fas fa-desktop"></i>Home</a></div>
            <div class="item">
                <a href="/admin-services" class="sub-btn"><i class="fas fa-table"></i>Services</a>
            </div>
            <div class="item">
                <a class="sub-btn"><i class="fas fa-table"></i>Books<i class="fas fa-angle-right dropdown"></i></a>
                <div class="sub-menu">
                    <a href="/catagory" class="sub-item">Catagory</a>
                    <a href="/subCatagory" class="sub-item">Sub Catagory</a>
                    <a href="/childCatagory" class="sub-item">Child Catagory</a>
                    <a href="/addbooks" class="sub-item">Add Books</a>
                </div>

            </div>
            <div class="item"><a href="/author"><i class="fas fa-table"></i>Author</a></div>
            <div class="item">
                <a class="sub-btn"><i class="fas fa-table"></i>Users<i class="fas fa-angle-right dropdown"></i></a>
                <div class="sub-menu">
                    <a href="/userrole" class="sub-item">Role</a>
                    <a href="/userdistrict" class="sub-item">District</a>
                </div>
            </div>
            <div class="item"><a href="/acceptuser"><i class="fas fa-table"></i>Accept User</a></div>
            <div class="item"><a href="/sliderimages"><i class="fas fa-table"></i>Slider Images</a></div>
            <div class="item"><a href="/reviews"><i class="fas fa-table"></i>Reviews</a></div>
            <div class="item"><a href="/footers"><i class="fas fa-table"></i>Footers</a></div>
            <div class="item"><a href="/team"><i class="fas fa-table"></i>Teams</a></div>
            <div class="item"><a href="#"><i class="fas fa-info-circle"></i>About</a></div>
            <div class="item"><form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit" style="background:none;border:0;color:inherit;cursor:pointer;padding:12px 20px;width:100%;text-align:left"><i class="fas fa-sign-out-alt"></i> Logout</button></form></div>
        </div>
    </div>