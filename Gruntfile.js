module.exports = function (grunt) {
    grunt.initConfig({
        pkg: grunt.file.readJSON('package.json'),
        //complie Js
        sass: {// Task
            dist: {// Target
                options: {// Target options
                    style: 'compressed'
                },
                files: {// Dictionary of files
                    'frontend/web/static/admin/dist/css/vendor.css': 'frontend/web/static/admin/dist/sass/vendors.scss',
                    'frontend/web/static/admin/dist/css/default.css': 'frontend/web/static/admin/dist/sass/default.scss',
                    'frontend/web/static/dist/css/vendors.css': 'frontend/web/static/dist/css/sass/vendors.scss',
                    'frontend/web/static/dist/css/default.css': 'frontend/web/static/dist/css/sass/default.scss'
                }
            }
        },
        watch: {
            css: {
                files: [
                    'frontend/web/static/admin/dist/sass/**/*.scss',
                    'frontend/web/static/dist/css/sass/**/*.scss'
                ],
                tasks: ['sass'],
                options: {
                    spawn: false,
                    livereload: true
                }
            }
        },
        //Minify JS
        uglify: {
            options: {
                mangle: false
            },
            product: {
                files: {
                    'frontend/web/static/admin/dist/deploy/app.min.js': [
                        "frontend/web/static/admin/dist/js/jquery.min.js", 
                        "frontend/web/static/admin/dist/js/moment.js", 
                        "frontend/web/static/admin/dist/js/prettify.js", 
                        "frontend/web/static/admin/dist/vendors/bootstrap/js/bootstrap.min.js", 
                        "frontend/web/static/admin/dist/vendors/dropzone/dropzone.js", 
                        "frontend/web/static/admin/dist/vendors/bootstrap-modal.js", 
                        "frontend/web/static/admin/dist/vendors/bootstrap-modalmanager.js", 
                        "frontend/web/static/admin/dist/vendors/bootbox.min.js", 
                        "frontend/web/static/admin/dist/vendors/bootstrap-datepicker/js/bootstrap-datepicker.js", 
                        "frontend/web/static/admin/dist/vendors/handlebars-v4.0.5.js", 
                        "frontend/web/static/admin/dist/vendors/toaster/toastr.min.js", 
                        "frontend/web/static/admin/dist/vendors/multiselect-bootstrap/dist/js/bootstrap-select.min.js", 
                        "frontend/web/static/admin/dist/vendors/jquery.nicescroll/js/jquery.nicescroll.min.js", 
                        "frontend/web/static/admin/dist/vendors/chosen-bootstrap/js/chosen.jquery.min.js", 
                        "frontend/web/static/admin/dist/vendors/initial/initial.js", 
                        "frontend/web/static/admin/dist/vendors/multi-select/js/multi-select.js", 
                        "frontend/web/static/dist/plugins/jquery.redirect/jquery.redirect.js", 
                        "frontend/web/static/admin/dist/vendors/fancybox/dist/jquery.fancybox.min.js", 
                        "frontend/web/static/admin/dist/vendors/highcharts/highcharts.js", 
                        "frontend/web/static/admin/dist/vendors/codemirror/codemirror.js", 
                        "frontend/web/static/admin/dist/js/app.js", 
                        "frontend/web/static/admin/dev/js/common/home.js", 
                        "frontend/web/static/admin/dev/js/common/status.js", 
                        "frontend/web/static/admin/dev/js/common/app.js", 
                        "frontend/web/static/admin/dev/js/common/yii.js", 
                        "frontend/web/static/admin/dev/js/common/yii.gridView.js", 
                        "frontend/web/static/admin/dev/js/common/jquery.pjax.js", 
                        "frontend/web/static/admin/dev/js/common/yii.validation.js", 
                        "frontend/web/static/admin/dev/js/common/yii.activeForm.js", 
                        "frontend/web/static/admin/dev/js/common/flash-message.js", 
                        "frontend/web/static/admin/dev/js/common/uploadfile.js", 
                        "frontend/web/static/admin/dev/js/common/student.js", 
                        "frontend/web/static/admin/dev/js/common/template.js", 
                        "frontend/web/static/admin/dev/js/location/location.js", 
                        "frontend/web/static/admin/dev/js/academic-year/academic-year.js", 
                        "frontend/web/static/admin/dev/js/block-date/block-date.js", 
                        "frontend/web/static/admin/dev/js/examcenter/examcenter.js", 
                        "frontend/web/static/admin/dev/js/user/user.js", 
                        "frontend/web/static/admin/dev/js/examcenter/calendar.js", 
                        "frontend/web/static/admin/dev/js/examiner/examiner.js", 
                        "frontend/web/static/admin/dev/js/regional/regional.js", 
                        "frontend/web/static/admin/dev/js/verifier/verifier.js", 
                        "frontend/web/static/admin/dev/js/mpdd/mpdd.js", 
                        "frontend/web/static/admin/dev/js/csc-wallet/csc-wallet.js",
                        "frontend/web/static/admin/dev/js/examcenter/admin-exam-center.js",
                        "frontend/web/static/admin/dev/js/exam/attendance.js",
                        "frontend/web/static/admin/dev/js/exam/exam-center.js",
                        "frontend/web/static/admin/dev/js/student-eservice/student-eservice.js"
                    ],
                    'frontend/web/static/dist/deploy/app.min.js': [
                        "frontend/web/static/dist/plugins/jquery/js/jquery.min.js",
                        "frontend/web/static/dist/plugins/dropzone/dropzone.min.js",
                        "frontend/web/static/dist/plugins/bootbox.min.js",
                        "frontend/web/static/dist/plugins/bootstrap/js/popper.min.js",
                        "frontend/web/static/dist/plugins/bootstrap/js/bootstrap.min.js",
                        "frontend/web/static/dist/plugins/slick/js/slick.min.js",
                        "frontend/web/static/dist/plugins/fancybox/js/jquery.fancybox.js",
                        "frontend/web/static/dist/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js",
                        "frontend/web/static/dist/plugins/chosen-bootstrap/js/chosen.jquery.min.js",
                        "frontend/web/static/dist/plugins/multi-select/js/multi-select.js",
                        "frontend/web/static/dist/plugins/newsbox/js/jquery.bootstrap.newsbox.min.js",
                        "frontend/web/static/dist/js/app.js",
                        "frontend/web/static/dist/dev/js/common/uploadfile.js",
                        "frontend/web/static/dist/dev/js/registration/registration.js",
                        "frontend/web/static/dist/dev/js/eservice/eservice.js",
                        "frontend/web/static/dist/dev/js/common/yii.js", 
                        "frontend/web/static/dist/dev/js/common/yii.gridView.js", 
                        "frontend/web/static/dist/dev/js/common/jquery.pjax.js", 
                        "frontend/web/static/dist/dev/js/common/yii.validation.js", 
                        "frontend/web/static/dist/dev/js/common/yii.activeForm.js"
                    ] 
                }
            }
        },
        //Minify Css Files
        cssmin: {
            options: {
                // processImport: false,
                shorthandCompacting: false,
                roundingPrecision: -1
            },
             product: {
                files: {
                    'frontend/web/static/admin/dist/deploy/app.min.css': [
                        "frontend/web/static/admin/dist/css/vendor.css",
                        "frontend/web/static/admin/dist/css/default.css",
                        "frontend/web/static/admin/dist/vendors/dropzone/css/dropzone.css",
                        "frontend/web/static/admin/dist/vendors/toaster/toastr.css",
                        "frontend/web/static/admin/dist/vendors/multiselect-bootstrap/dist/css/bootstrap-select.min.css",
                        "frontend/web/static/admin/dist/vendors/fancybox/dist/jquery.fancybox.min.css",
                        "frontend/web/static/admin/dist/vendors/codemirror/codemirror.css"
                    ],
                    'frontend/web/static/dist/deploy/app.min.css': [
                        "frontend/web/static/dist/css/vendors.css",
                        "frontend/web/static/dist/css/default.css"
                    ]
                }
            }
        }
    });

    grunt.event.on('watch', function (action, filepath, target) {
        grunt.log.writeln(target + ': ' + filepath + ' has ' + action);
    });

    grunt.loadNpmTasks('grunt-contrib-uglify');
    grunt.loadNpmTasks('grunt-contrib-cssmin');
    grunt.loadNpmTasks('grunt-contrib-sass');
    grunt.loadNpmTasks('grunt-contrib-watch');

    // Default task(s).
    grunt.registerTask('default', ['uglify', 'cssmin', 'sass']);
};
