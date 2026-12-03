<x-app-layout>
    <div style="background:#f4f7fb; min-height:100vh;">

        <!-- Header -->
        <div style="background:#142d4e; padding:35px 40px; color:white;">
            <h1 style="font-size:30px; font-weight:bold;">
                OLMS Dashboard
            </h1>
            <p style="font-size:15px; margin-top:8px; color:#ffffff;">
                Online Learning Management System
            </p>
        </div>

        <div style="padding:35px 40px;">

            <h2 style="font-size:24px; font-weight:bold; color:#142d4e; margin-bottom:25px;">
                Welcome to OLMS
            </h2>

            <!-- Dashboard Cards -->
            <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(230px,1fr)); gap:22px;">

                <!-- Students -->
                <div style="background:white; padding:25px; border-radius:12px; border:1px solid #dce5ef; box-shadow:0 3px 10px #00000010;">
                    <h3 style="font-size:20px; font-weight:bold; color:#142d4e;">Students</h3>
                    <p style="color:#475569; margin-top:10px;">Manage student information and records.</p>
                    <a href="/students" style="display:inline-block; margin-top:20px; background:#1d4ed8; color:white; padding:11px 20px; border-radius:7px; text-decoration:none; font-weight:bold;">Manage Students</a>
                </div>

                <!-- Courses -->
                <div style="background:white; padding:25px; border-radius:12px; border:1px solid #dce5ef; box-shadow:0 3px 10px #00000010;">
                    <h3 style="font-size:20px; font-weight:bold; color:#142d4e;">Courses</h3>
                    <p style="color:#475569; margin-top:10px;">Organize courses and subjects.</p>
                    <a href="/courses" style="display:inline-block; margin-top:20px; background:#1d4ed8; color:white; padding:11px 20px; border-radius:7px; text-decoration:none; font-weight:bold;">Manage Courses</a>
                </div>

                <!-- Teachers -->
                <div style="background:white; padding:25px; border-radius:12px; border:1px solid #dce5ef; box-shadow:0 3px 10px #00000010;">
                    <h3 style="font-size:20px; font-weight:bold; color:#142d4e;">Teachers</h3>
                    <p style="color:#475569; margin-top:10px;">Organize teacher information.</p>
                    <a href="/teachers" style="display:inline-block; margin-top:20px; background:#1d4ed8; color:white; padding:11px 20px; border-radius:7px; text-decoration:none; font-weight:bold;">Manage Teachers</a>
                </div>

                <!-- Assignments -->
                <div style="background:white; padding:25px; border-radius:12px; border:1px solid #dce5ef; box-shadow:0 3px 10px #00000010;">
                    <h3 style="font-size:20px; font-weight:bold; color:#142d4e;">Assignments</h3>
                    <p style="color:#475569; margin-top:10px;">Manage learning activities and assignments.</p>
                    <a href="/assignments" style="display:inline-block; margin-top:20px; background:#1d4ed8; color:white; padding:11px 20px; border-radius:7px; text-decoration:none; font-weight:bold;">Manage Assignments</a>
                </div>

                <!-- Learning Materials -->
                <div style="background:white; padding:25px; border-radius:12px; border:1px solid #dce5ef; box-shadow:0 3px 10px #00000010;">
                    <h3 style="font-size:20px; font-weight:bold; color:#142d4e;">Learning Materials</h3>
                    <p style="color:#475569; margin-top:10px;">Upload and manage learning materials.</p>
                    <a href="{{ route('learning-materials.index') }}" style="display:inline-block; margin-top:20px; background:#1d4ed8; color:white; padding:11px 20px; border-radius:7px; text-decoration:none; font-weight:bold;">Manage Learning Materials</a>
                </div>

                <!-- Student Submissions -->
                <div style="background:white; padding:25px; border-radius:12px; border:1px solid #dce5ef; box-shadow:0 3px 10px #00000010;">
                    <h3 style="font-size:20px; font-weight:bold; color:#142d4e;">Student Submissions</h3>
                    <p style="color:#475569; margin-top:10px;">View and manage student assignment submissions.</p>
                    <a href="{{ route('submissions.index') }}" style="display:inline-block; margin-top:20px; background:#1d4ed8; color:white; padding:11px 20px; border-radius:7px; text-decoration:none; font-weight:bold;">Manage Submissions</a>
                </div>

            </div>

            <!-- About OLMS -->
            <div style="background:white; margin-top:30px; padding:25px; border-radius:12px; border:1px solid #dce5ef;">
                <h3 style="font-size:20px; font-weight:bold; color:#142d4e;">
                    About OLMS
                </h3>
                <p style="color:#475569; margin-top:10px; line-height:1.7;">
                    The Online Learning Management System (OLMS) helps manage
                    students, teachers, courses, assignments, learning materials,
                    and student submissions in one system.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>