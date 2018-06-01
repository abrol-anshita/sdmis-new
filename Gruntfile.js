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
                        "frontend/web/static/admin/dist/js/scripts.min.js",
                        "frontend/web/static/admin/dist/js/prettify.js",
                        "frontend/web/static/admin/dist/js/jscolor.js",
                        "frontend/web/static/admin/dist/js/app.js",
                        "frontend/web/static/admin/dist/vendors/dropzone/dropzone.js",
                        "frontend/web/static/admin/dist/vendors/bootstrap-modal.js",
                        "frontend/web/static/admin/dist/vendors/bootstrap-modalmanager.js",
                        "frontend/web/static/admin/dist/vendors/bootbox.min.js",
                        "frontend/web/static/admin/dist/vendors/bootstrap-datepicker/js/bootstrap-datepicker.js",
                        "frontend/web/static/admin/dist/vendors/handlebars-v4.0.5.js",
                        "frontend/web/static/admin/dist/vendors/toaster/toastr.min.js",
                        "frontend/web/static/admin/dist/vendors/multiselect-bootstrap/dist/js/bootstrap-select.min.js",
                        "frontend/web/static/admin/dist/vendors/jquery.nicescroll/js/jquery.nicescroll.min.js",
                        "frontend/web/static/admin/dist/vendors/owlcarousel/js/owl.carousel.js",
                        "frontend/web/static/admin/dist/vendors/fancybox/dist/jquery.fancybox.min.js",
                        "frontend/web/static/admin/dist/vendors/multi-select-combo-Box/jquery.selectlistactions.js",
                        "frontend/web/static/admin/dist/vendors/bootstrap-daterangepicker/moment.min.js",
                        "frontend/web/static/admin/dist/vendors/bootstrap-daterangepicker/daterangepicker.js",
                        "frontend/web/static/admin/dev/js/common/yii.js",
                        "frontend/web/static/admin/dev/js/common/yii.gridView.js",
                        "frontend/web/static/admin/dev/js/common/jquery.pjax.js",
                        "frontend/web/static/admin/dev/js/common/yii.validation.js",
                        "frontend/web/static/admin/dev/js/common/yii.activeForm.js",
                    ]
                }
            }
        },
        cachebreaker: {
            prod: {
                options: {
                    match: ['app.min.js', 'app.min.css']
                },
                files: {
                    src: [
                        'frontend/modules/admin/views/layouts/partials/_javascript.php',
                        'frontend/modules/admin/views/layouts/main.php',
                        
                        'frontend/views/layouts/partials/_javascript.php',
                        'frontend/views/layouts/main.php',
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
                        "frontend/web/static/admin/dist/css/prettify.css",
                        "frontend/web/static/admin/dist/vendors/dropzone/css/dropzone.css",
                        "frontend/web/static/admin/dist/vendors/toaster/toastr.css",
                        "frontend/web/static/admin/dist/vendors/multiselect-bootstrap/dist/css/bootstrap-select.min.css",
                        "frontend/web/static/admin/dist/vendors/fancybox/dist/jquery.fancybox.min.css",
                        "frontend/web/static/admin/dist/vendors/bootstrap-daterangepicker/daterangepicker.css"
                    ]
                }
            },
            frontend: {
                files: {
//                    'frontend/web/static/dist/deploy/app.min.css': [
//                        "frontend/web/static/dist/css/vendor.css",
//                        "frontend/web/static/dist/css/default.css"
//                    ]
                }
            }
        }
    });

    grunt.event.on('watch', function (action, filepath, target) {
        grunt.log.writeln(target + ': ' + filepath + ' has ' + action);
    });

    grunt.loadNpmTasks('grunt-contrib-uglify');
    grunt.loadNpmTasks('grunt-cache-breaker');
    grunt.loadNpmTasks('grunt-contrib-cssmin');
    grunt.loadNpmTasks('grunt-contrib-sass');
    grunt.loadNpmTasks('grunt-contrib-watch');

    // Default task(s).
    grunt.registerTask('default', ['uglify', 'cssmin', 'cachebreaker']);
};
