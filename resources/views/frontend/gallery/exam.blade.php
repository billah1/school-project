@extends('frontend.master')


@section('title','Public exam Page')

@section('body')
     <!-- Public Exam Data Area -->
     <section class="public-exam-data running-student-data">
       <div class="container">
         <div class="row justify-content-center">
           <div class="col-lg-6 col-xl-4 col-md-8 col-12">
             <div class="running-student-data-head">
               <div class="form-group">
                 <label>শিক্ষাবর্ষ </label>
                 <select style="display: none">
                   <option data-display="2023" />২০২৩ 
                   <option value="1" />২০২২ 
                   <option value="2" />২০২১ 
                   <option value="3" />২০২০ 
                 </select>
               </div>
               <div class="form-group">
                 <label>পরীক্ষার নাম নির্বাচন করুন </label>
                 <select style="display: none">
                   <option data-display="সকল পরীক্ষা" />সকল পরীক্ষা 
                   <option value="1" />এইচএসসি 
                   <option value="2" />এসএসসি 
                   <option value="3" />জেএসসি 
                   <option value="5" />পিএসসি 
                 </select>
               </div>
             </div>
           </div>
         </div>
         <div class="row">
           <div class="col-12">
             <div class="public-exam-data-main running-student-data-main">
               <table class="public-exam-data-table running-student-data-table">
                 <thead>
                   <tr>
                     <th scope="col">পরীক্ষার নাম </th>
                     <th scope="col">সাল </th>
                     <th scope="col">সর্বোমোট পরীক্ষার্থী </th>
                     <th scope="col">উত্তীর্ণ ছাত্র </th>
                     <th scope="col">উত্তীর্ণ ছাত্রী </th>
                     <th scope="col">অকৃতকার্য ছাত্র </th>
                     <th scope="col">অকৃতকার্য ছাত্রী </th>
                     <th scope="col">সর্বোমোট উত্তীর্ণ </th>
                     <th scope="col">সর্বোমোট অকৃতকার্য </th>
                     <th scope="col">পাসের হার </th>
                   </tr>
                 </thead>
                 <tbody>
                   <tr>
                     <td scope="row">এইচএসসি </td>
                     <td>২০২৩ </td>
                     <td>২০০ </td>
                     <td>৯০ </td>
                     <td>৮০ </td>
                     <td>১০ </td>
                     <td>২০ </td>
                     <td>১৭০ </td>
                     <td>৩০ </td>
                     <td>৮৫% </td>
                   </tr>
                   <tr>
                     <td scope="row">এসএসসি </td>
                     <td>২০২৩ </td>
                     <td>১২০ </td>
                     <td>৮০ </td>
                     <td>৪০ </td>
                     <td>০ </td>
                     <td>০ </td>
                     <td>১২০ </td>
                     <td>০ </td>
                     <td>১০০% </td>
                   </tr>
                   <tr>
                     <td scope="row">জেএসসি </td>
                     <td>২০২৩ </td>
                     <td>১৬০ </td>
                     <td>৬০ </td>
                     <td>৭০ </td>
                     <td>২০ </td>
                     <td>১০ </td>
                     <td>১৩০ </td>
                     <td>৩০ </td>
                     <td>৮৫% </td>
                   </tr>
                   <tr>
                     <td scope="row">পিএসসি </td>
                     <td>২০২৩ </td>
                     <td>১৬০ </td>
                     <td>৬০ </td>
                     <td>৭০ </td>
                     <td>২০ </td>
                     <td>১০ </td>
                     <td>১৩০ </td>
                     <td>৩০ </td>
                     <td>৮৫.৮% </td>
                   </tr>
                 </tbody>
               </table>
             </div>
           </div>
         </div>
       </div>
     </section>
     <!-- End Public Exam Data Area -->

@endsection