<div class="table-responsive">
    <table id="recording_table" class="table  table-bordered table-sm">
      <tbody>
        @foreach($q_data as $key => $r_data)
          <tr>
            <th>Entry Date</th>
            <td>{{date("Y-m-d H:i:s",$r_data->time_id)}}</td>
            <th>Modify Time</th>
            <td>{{date("Y-m-d H:i:s",$r_data->modify_time)}}</td>
          </tr>
          <tr>
            <th>Agent</th>
            <td>{{$r_data->agent}}</td>
            <th>Disposition</th>
            <td>{{$r_data->status}}</td>
          </tr>
          <tr>
            <th>CLI</th>
            <td>{{$r_data->cli}}</td>
            <th>Call Type</th>
            <td>{{$r_data->call_type}}</td>
          </tr>
          <tr>
            <th>Manual Dialed</th>
            <td colspan="3">{{$r_data->manual_being_dialed}}</td>
          </tr>
          
         @foreach($question as $q => $field)
         
          @php
              if($count == 2)
                $count = 0;	
              if($count == 0)
                $tableRows .= '<tr>';
              elseif($count == 2)
                $tableRows .= '</tr>';
                
              $fieldAnswer = $r_data->$q;

              if($questionType[$q] == "checkbox")
              {

                $fieldAnswerOptions = explode("~",$fieldAnswer);
                $fieldAnswer = '<table><tr>';
                foreach($fieldAnswerOptions as $option )
                {
                  if($option != '')
                    $fieldAnswer .= '<td>'.$option.'</td>';
                }
                $fieldAnswer .= '</tr></table>';
              }

              if($questionType[$q] == "label")
              {
                $tableRows .= '</tr><tr><td colspan=4  style="background-color:#000; color:#FFFFFF;font-family:Arial, Helvetica, sans-serif; font-size:12px; " ><b>&nbsp;'.$field.'</b></td>';
                $count = 1;	
                
              }else{
                $tableRows .= '<th>'.$field.'</th>';
                  $tableRows .= '<td>'.$fieldAnswer.'&nbsp;</td>';
              }
              $count++;
            
            
          @endphp
        @endforeach
        {!! $tableRows !!}  
        @endforeach
        
        
        
      </tbody>
    </table>
</div>