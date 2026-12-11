<div class="container-fluid">
    <div class="row">
        <!-- Left Sidebar start-->
        <div class="side-menu-fixed">
            <div class="scrollbar side-menu-bg">
                <ul class="nav navbar-nav side-menu" id="sidebarnav">
                    <!-- Dashboard -->
                    <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <a href="{{ route('dashboard') }}"><i class="ti-home"></i><span class="right-nav-text">لوحة التحكم</span></a>
                    </li>

                    @if (auth()->user()->hasRole('admin', 'teacher', 'student', 'parent'))
                    <!-- Library (everyone; content limited to the user's sections) -->
                    <li class="{{ request()->routeIs('library.*') ? 'active' : '' }}">
                        <a href="{{ route('library.index') }}"><i class="ti-book"></i><span class="right-nav-text">المكتبة</span></a>
                    </li>
                    @endif

                    @if (auth()->user()->hasRole('teacher', 'student', 'parent'))
                        <li class="{{ request()->routeIs('timetable.mine') ? 'active' : '' }}">
                            <a href="{{ route('timetable.mine') }}"><i class="ti-calendar"></i><span class="right-nav-text">الجدول الدراسي</span></a>
                        </li>
                    @endif

                    @if (auth()->user()->isAdmin())
                        <li class="mt-10 mb-10 text-muted pl-4 font-medium menu-title">الإدارة</li>

                        <!-- Academic structure -->
                        @php($academicOpen = request()->routeIs('grades.*', 'classrooms.*', 'sections.*', 'timetable.edit'))
                        <li>
                            <a href="javascript:void(0);" data-toggle="collapse" data-target="#academic-menu"
                                aria-expanded="{{ $academicOpen ? 'true' : 'false' }}">
                                <div class="pull-left"><i class="ti-layers"></i><span class="right-nav-text">الهيكل الأكاديمي</span></div>
                                <div class="pull-right"><i class="ti-plus"></i></div>
                                <div class="clearfix"></div>
                            </a>
                            <ul id="academic-menu" class="collapse {{ $academicOpen ? 'show' : '' }}" data-parent="#sidebarnav">
                                <li><a href="{{ route('grades.index') }}">المراحل الدراسية</a></li>
                                <li><a href="{{ route('classrooms.index') }}">الصفوف الدراسية</a></li>
                                <li><a href="{{ route('sections.index') }}">الفصول الدراسية</a></li>
                                <li><a href="{{ route('timetable.edit') }}">الجدول الدراسي</a></li>
                            </ul>
                        </li>

                        <!-- Teachers -->
                        <li class="{{ request()->routeIs('teachers.*') ? 'active' : '' }}">
                            <a href="{{ route('teachers.index') }}"><i class="ti-user"></i><span class="right-nav-text">المعلمون</span></a>
                        </li>

                        <!-- Guardians -->
                        <li class="{{ request()->routeIs('guardians.*') ? 'active' : '' }}">
                            <a href="{{ route('guardians.index') }}"><i class="ti-id-badge"></i><span class="right-nav-text">أولياء الأمور</span></a>
                        </li>

                        <!-- Students -->
                        <li class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
                            <a href="{{ route('students.index') }}"><i class="ti-face-smile"></i><span class="right-nav-text">الطلاب</span></a>
                        </li>
                    @endif

                    @if (auth()->user()->hasRole(\App\Models\User::ROLE_TEACHER))
                        <li class="mt-10 mb-10 text-muted pl-4 font-medium menu-title">المعلم</li>

                        <li class="{{ request()->routeIs('teacher.sections') ? 'active' : '' }}">
                            <a href="{{ route('teacher.sections') }}"><i class="ti-layers"></i><span class="right-nav-text">فصولي</span></a>
                        </li>
                    @endif

                    @if (auth()->user()->hasRole(\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_ACCOUNTANT))
                        <!-- Finance -->
                        @php($financeOpen = request()->routeIs('finance.*'))
                        <li>
                            <a href="javascript:void(0);" data-toggle="collapse" data-target="#finance-menu"
                                aria-expanded="{{ $financeOpen ? 'true' : 'false' }}">
                                <div class="pull-left"><i class="ti-money"></i><span class="right-nav-text">المالية</span></div>
                                <div class="pull-right"><i class="ti-plus"></i></div>
                                <div class="clearfix"></div>
                            </a>
                            <ul id="finance-menu" class="collapse {{ $financeOpen ? 'show' : '' }}" data-parent="#sidebarnav">
                                <li><a href="{{ route('finance.fees.index') }}">الرسوم الدراسية</a></li>
                                <li><a href="{{ route('finance.accounts.index') }}">حسابات الطلاب</a></li>
                                <li><a href="{{ route('finance.payments.index') }}">المدفوعات</a></li>
                            </ul>
                        </li>
                    @endif

                    @if (auth()->user()->hasRole(\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_TEACHER))
                        <!-- Attendance (admin: all sections, teacher: own sections) -->
                        @php($attendanceOpen = request()->routeIs('attendance.*'))
                        <li>
                            <a href="javascript:void(0);" data-toggle="collapse" data-target="#attendance-menu"
                                aria-expanded="{{ $attendanceOpen ? 'true' : 'false' }}">
                                <div class="pull-left"><i class="ti-check-box"></i><span class="right-nav-text">الحضور والغياب</span></div>
                                <div class="pull-right"><i class="ti-plus"></i></div>
                                <div class="clearfix"></div>
                            </a>
                            <ul id="attendance-menu" class="collapse {{ $attendanceOpen ? 'show' : '' }}" data-parent="#sidebarnav">
                                <li><a href="{{ route('attendance.index') }}">تسجيل الحضور</a></li>
                                <li><a href="{{ route('attendance.report') }}">التقرير الشهري</a></li>
                            </ul>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        <!-- Left Sidebar End-->

        <!--=================================
