module.exports = function (grunt) {
    grunt.initConfig({
        pkg: grunt.file.readJSON('package.json'),
        //complie Js
        sass: {// Task
            dist: {// Target
                options: {// Target options
                    style: 'compressed',
                    sourcemap: false
                },
                files: {// Dictionary of files
                    'backend/web/static/dist/css/vendor.css': 'backend/web/static/dist/sass/vendors.scss',
                    'backend/web/static/dist/css/default.css': 'backend/web/static/dist/sass/default.scss',
                    'backend/web/static/dist/css/vendor_v2.css': 'backend/web/static/dist/sass_v2/vendors_v2.scss',
                    'backend/web/static/dist/css/default_v2.css': 'backend/web/static/dist/sass_v2/default_v2.scss',
                    'frontend/web/static/dist/css/vendors.css': 'frontend/web/static/dist/css/sass/vendors.scss',
                    'frontend/web/static/dist/css/default.css': 'frontend/web/static/dist/css/sass/default.scss',
                    'ai/web/static/dist/css/vendors.css': 'ai/web/static/dist/css/sass/vendors.scss',
                    'ai/web/static/dist/css/default.css': 'ai/web/static/dist/css/sass/default.scss'
                }
            }
        },
        watch: {
            css: {
                files: [
                    'backend/web/static/dist/sass/**/*.scss',
                    'backend/web/static/dist/sass_v2/**/*.scss',
                    'frontend/web/static/dist/css/sass/**/*.scss',
                    'ai/web/static/dist/css/sass/**/*.scss'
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
            backend: {
                files: {
                    'backend/web/static/dist/deploy/app.min.js': [
                        "backend/web/static/dist/js/jquery.min.js",
                        "backend/web/static/dist/js/moment.js",
                        "backend/web/static/dist/js/prettify.js",
                        "backend/web/static/dist/vendors/bootstrap/js/popper.min.js",
                        "backend/web/static/dist/vendors/bootstrap/js/bootstrap.min.js",
                        "backend/web/static/dist/vendors/dropzone/dropzone.js",
                        "backend/web/static/dist/vendors/bootstrap-modal.js",
                        "backend/web/static/dist/vendors/bootstrap-modalmanager.js",
                        "backend/web/static/dist/vendors/bootbox.min.js",
                        "backend/web/static/dist/vendors/bootstrap-datepicker/js/bootstrap-datepicker.js",
                        "backend/web/static/dist/vendors/bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js",
                        "backend/web/static/dist/vendors/new-bootstrap-datepicker/js/moment.js",
                        "backend/web/static/dist/vendors/new-bootstrap-datepicker/js/bootstrap-datetimepicker.js",
                        "backend/web/static/dist/vendors/handlebars-v4.0.5.js",
                        "backend/web/static/dist/vendors/toaster/toastr.min.js",
                        "backend/web/static/dist/vendors/multiselect-bootstrap/dist/js/bootstrap-select.min.js",
                        "backend/web/static/dist/vendors/jquery.nicescroll/js/jquery.nicescroll.min.js",
                        "backend/web/static/dist/vendors/chosen-bootstrap/js/chosen.jquery.min.js",
                        "backend/web/static/dist/vendors/initial/initial.js",
                        "backend/web/static/dist/vendors/multi-select/js/multi-select.js",
                        "backend/web/static/dist/vendors/fancybox/dist/jquery.fancybox.min.js",
                        "backend/web/static/dist/vendors/highcharts/highcharts.js",
                        "backend/web/static/dist/vendors/codemirror/codemirror.js",
                        "backend/web/static/dist/vendors/multi-select-combo-Box/example/js/jquery.selectlistactions.js",
                        "backend/web/static/dist/vendors/cropper/dist/cropper.min.js", 
                        "backend/web/static/dist/vendors/crypto-js/crypto-js.js",    
                        "backend/web/static/dist/js/jquery.sumoselect.min.js",
                        "backend/web/static/dist/js/app.js",
                        "backend/web/static/dist/js/app_new.js",    
                        "backend/web/static/dev/js/examcenter/examcenter.js",
                        "backend/web/static/dev/js/common/home.js",
                        "backend/web/static/dev/js/common/status.js",
                        "backend/web/static/dev/js/common/app.js",
                        "backend/web/static/dev/js/common/yii.js",
                        "backend/web/static/dev/js/common/yii.gridView.js",
                        "backend/web/static/dev/js/common/jquery.pjax.js",
                        "backend/web/static/dev/js/common/yii.validation.js",
                        "backend/web/static/dev/js/common/yii.activeForm.js",
                        "backend/web/static/dev/js/common/flash-message.js",
                        "backend/web/static/dev/js/common/uploadfile.js",
                        "backend/web/static/dev/js/common/student.js",
                        "backend/web/static/dev/js/common/crop.js",
                        "backend/web/static/dev/js/common/auth.js",
                        "backend/web/static/dev/js/common/template.js",
                        "backend/web/static/dev/js/location/location.js",
                        "backend/web/static/dev/js/academic-year/academic-year.js",
                        "backend/web/static/dev/js/block-date/block-date.js",    
                        "backend/web/static/dev/js/examcenter/admin-exam-center.js",
                        "backend/web/static/dev/js/user/user.js",
                        "backend/web/static/dev/js/examcenter/calendar.js",
                        "backend/web/static/dev/js/examiner/examiner.js",
                        "backend/web/static/dev/js/regional/regional.js",
                        "backend/web/static/dev/js/verifier/verifier.js",
                        "backend/web/static/dev/js/mpdd/mpdd.js",
                        "backend/web/static/dev/js/csc-wallet/csc-wallet.js",
                        "backend/web/static/dev/js/exam/exam-center.js",
                        "backend/web/static/dev/js/exam/attendance.js",
                        "backend/web/static/dev/js/student-eservice/student-eservice.js",
                        "backend/web/static/dev/js/student-result-correction/student-result-correction.js",
                        "backend/web/static/dev/js/report/account.js",
                        "backend/web/static/dev/js/study-center/study-center.js",
                        "backend/web/static/dev/js/study-center/pcp.js",
                        "backend/web/static/dev/js/study-center/tma-allocation.js",
                        "backend/web/static/dev/js/study-center/ai.js",
                        "backend/web/static/dev/js/tma/tma.js",
                        "backend/web/static/dev/js/obe-result/obe-result.js",
                        "backend/web/static/dev/js/center-registration/center-registration.js",
                        "backend/web/static/dev/js/exam-on-demand/exam-on-demand.js",
                        "backend/web/static/dev/js/report/report.js",
                        "backend/web/static/dev/js/award-entry/award-entry.js",
                        "backend/web/static/dev/js/toc-manager/toc-manager.js",
                        "backend/web/static/dev/js/transaction/transaction.js",
                        "backend/web/static/dev/js/summative-assessment/summative.js",
                        "backend/web/static/dev/js/pcp-allocation/pcp-allocation.js",
                        "backend/web/static/dev/js/subject-expert/subject-expert.js",
                        "backend/web/static/dev/js/dashboard-notification/index.js",
                        "backend/web/static/dev/js/agniveer/agniveer.js",
                        "backend/web/static/dev/js/log-result-pla/index.js",                 
                        "backend/web/static/dev/js/student-api-data/student-api-data.js",                   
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
                        "frontend/web/static/dist/plugins/cropper/dist/cropper.js",
                        "frontend/web/static/dist/plugins/crypto-js/crypto-js.js",
                        "frontend/web/static/dist/js/app.js",
                        "frontend/web/static/dist/dev/js/common/uploadfile.js",
                        "frontend/web/static/dist/dev/js/registration/registration.js",
                        "frontend/web/static/dist/dev/js/eservice/eservice.js",
                        "frontend/web/static/dist/dev/js/exam/exam.js",
                        "frontend/web/static/dist/dev/js/common/crop.js",
                        "frontend/web/static/dist/dev/js/common/auth.js",
                        "frontend/web/static/dist/dev/js/common/yii.js",
                        "frontend/web/static/dist/dev/js/common/yii.gridView.js",
                        "frontend/web/static/dist/dev/js/common/jquery.pjax.js",
                        "frontend/web/static/dist/dev/js/common/yii.validation.js",
                        "frontend/web/static/dist/dev/js/common/yii.activeForm.js",
                        "frontend/web/static/dist/dev/js/tma/tma.js",
                        "frontend/web/static/dist/dev/js/subject-expert/subject-expert.js",
                         "frontend/web/static/dist/dev/js/result-correction/result-correction.js",
                        "frontend/web/static/dist/dev/js/digital-library/digital-library.js"
                    ],
                    'result/web/static/default/dist/deploy/app.min.js': [
                        "result/web/static/default/dist/js/jquery.min.js",
                        "result/web/static/default/dist/js/moment.js",
                        "result/web/static/default/dist/js/prettify.js",
                        "result/web/static/default/dist/vendors/bootstrap/js/bootstrap.min.js",
                        "result/web/static/default/dist/vendors/dropzone/dropzone.js",
                        "result/web/static/default/dist/vendors/bootstrap-modal.js",
                        "result/web/static/default/dist/vendors/bootstrap-modalmanager.js",
                        "result/web/static/default/dist/vendors/bootbox.min.js",
                        "result/web/static/default/dist/vendors/handlebars-v4.0.5.js",
                        "result/web/static/default/dist/vendors/toaster/toastr.min.js",
                        "result/web/static/default/dist/vendors/initial/initial.js",
                        "result/web/static/default/dist/vendors/highcharts/highcharts.js",
                        "result/web/static/default/dist/vendors/jquery.nicescroll/js/jquery.nicescroll.min.js",
                        "result/web/static/default/dist/vendors/chosen-bootstrap/js/chosen.jquery.min.js",
                        "result/web/static/default/dist/vendors/bootstrap-datepicker/js/bootstrap-datepicker.js",
                        "result/web/static/default/dist/js/app.js",
                        "result/web/static/default/dev/js/common/app.js",
                        "result/web/static/default/dev/js/common/yii.js",
                        "result/web/static/default/dev/js/common/yii.gridView.js",
                        "result/web/static/default/dev/js/common/jquery.pjax.js",
                        "result/web/static/default/dev/js/common/yii.validation.js",
                        "result/web/static/default/dev/js/common/yii.activeForm.js",
                        "result/web/static/default/dev/js/common/flash-message.js",
                        "result/web/static/default/dev/js/common/home.js",
                        "result/web/static/default/dev/js/common/uploadfile.js",
                        "result/web/static/default/dev/js/common/result-analytics.js",
                        "result/web/static/default/dev/js/common/result.js"
                    ],
                    'result/web/static/dist/deploy/app.min.js': [
                        "result/web/static/dist/vendors/jquery/js/jquery.min.js",
                        "result/web/static/dist/vendors/jquery-migrate-1.2.1.min.js",
                        "result/web/static/dist/vendors/bootstrap/js/bootstrap.min.js",
                        "result/web/static/dist/vendors/bootstrap-datepicker/js/bootstrap-datepicker.js",
                        "result/web/static/dist/js/app.js",
                        "result/web/static/dev/js/result.js",
                        "result/web/static/dev/js/yii.activeForm.js",
                        "result/web/static/dev/js/yii.gridView.js",
                        "result/web/static/dev/js/yii.js",
                        "result/web/static/dev/js/yii.validation.js"
                    ],
                    'ai/web/static/dist/deploy/app.min.js': [
                        "ai/web/static/dist/plugins/jquery/js/jquery.min.js",
                        "ai/web/static/dist/plugins/dropzone/dropzone.min.js",
                        "ai/web/static/dist/plugins/bootbox.min.js",
                        "ai/web/static/dist/plugins/bootstrap/js/popper.min.js",
                        "ai/web/static/dist/plugins/bootstrap/js/bootstrap.min.js",
                        "ai/web/static/dist/plugins/slick/js/slick.min.js",
                        "ai/web/static/dist/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js",
                        "ai/web/static/dist/plugins/chosen-bootstrap/js/chosen.jquery.min.js",
                        "ai/web/static/dist/plugins/multi-select/js/multi-select.js",
                        "ai/web/static/dist/plugins/newsbox/js/jquery.bootstrap.newsbox.min.js",
                        "ai/web/static/dist/plugins/cropper/dist/cropper.js",
                        "ai/web/static/dist/js/app.js",
                        "ai/web/static/dist/dev/js/common/uploadfile.js",
                        "ai/web/static/dist/dev/js/registration/registration.js",
                        "ai/web/static/dist/dev/js/common/crop.js",
                        "ai/web/static/dist/dev/js/common/yii.js",
                        "ai/web/static/dist/dev/js/common/yii.validation.js",
                        "ai/web/static/dist/dev/js/common/yii.activeForm.js",
                        "ai/web/static/dist/dev/js/common/yii.gridView.js",
                        "ai/web/static/dist/dev/js/common/jquery.pjax.js"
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
                    'backend/web/static/dist/deploy/app.min.css': [
                        "backend/web/static/dist/css/vendor.css",
                        "backend/web/static/dist/css/default.css",
                        "backend/web/static/dist/css/vendor_v2.css",
                        "backend/web/static/dist/css/default_v2.css",
                        "backend/web/static/dist/vendors/dropzone/css/dropzone.css",
                        "backend/web/static/dist/vendors/toaster/toastr.css",
                        "backend/web/static/dist/vendors/multiselect-bootstrap/dist/css/bootstrap-select.min.css",
                        "backend/web/static/dist/vendors/fancybox/dist/jquery.fancybox.min.css",
                        "backend/web/static/dist/vendors/codemirror/codemirror.css",
                        "backend/web/static/dist/vendors/multi-select-combo-Box/example/css/site.css",
                        "backend/web/static/dist/vendors/cropper/dist/cropper.css",
                        "backend/web/static/dist/vendors/sumo-select/sumoselect.min.css"
                    ],
                    'frontend/web/static/dist/deploy/app.min.css': [
                        "frontend/web/static/dist/css/vendors.css",
                        "frontend/web/static/dist/css/default.css",
                        "frontend/web/static/dist/plugins/cropper/dist/cropper.css"
                    ],
                    'result/web/static/default/dist/deploy/app.min.css': [
                        "result/web/static/default/dist/css/vendor.css",
                        "result/web/static/default/dist/css/default.css",
                        "result/web/static/default/dist/vendors/dropzone/css/dropzone.css",
                        "result/web/static/default/dist/vendors/toaster/toastr.css"
                    ],
                    'result/web/static/dist/deploy/app.min.css': [
                        "result/web/static/dist/css/vendor.css",
                        "result/web/static/dist/css/default.css",
                        "result/web/static/dist/css/dependency.css"
                    ],
                    'ai/web/static/dist/deploy/app.min.css': [
                        "ai/web/static/dist/css/vendors.css",
                        "ai/web/static/dist/css/default.css",
                        "ai/web/static/dist/plugins/cropper/dist/cropper.css"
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
