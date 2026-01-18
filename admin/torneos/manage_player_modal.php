<?php
require_once('../../config.php');
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry = $conn->query("SELECT * from `tournament_players` where id = '{$_GET['id']}' ");
    if($qry->num_rows > 0){
        foreach($qry->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }
}
?>
<div class="container-fluid">
    <form action="" id="player-form">
        <input type="hidden" name ="id" value="<?php echo isset($id) ? $id : '' ?>">
        <div class="form-group">
            <label for="name" class="control-label">Nombre Completo</label>
            <input type="text" name="name" id="name" class="form-control rounded-0" value="<?php echo isset($name) ? $name : ''; ?>" required>
        </div>
        <div class="form-group">
            <label for="department" class="control-label">Departamento</label>
            <input type="text" name="department" id="department" class="form-control rounded-0" value="<?php echo isset($department) ? $department : ''; ?>" required>
        </div>
        <div class="form-group">
            <label for="club" class="control-label">Club / Billar</label>
            <input type="text" name="club" id="club" class="form-control rounded-0" value="<?php echo isset($club) ? $club : ''; ?>" required>
        </div>
    </form>
</div>
<script>
    $(function(){
        $('#player-form').submit(function(e){
            e.preventDefault();
            var _this = $(this)
            $('.err-msg').remove();
            start_loader();
            $.ajax({
                url:_base_url_+"classes/Master.php?f=save_player",
                data: new FormData($(this)[0]),
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                type: 'POST',
                dataType: 'json',
                error:err=>{
                    console.log(err)
                    alert_toast("An error occured",'error');
                    end_loader();
                },
                success:function(resp){
                    if(typeof resp =='object' && resp.status == 'success'){
                        // If we are in the bracket view context (which might be the case if ID refers to tournament, 
                        // but here this modal is generic. Simple reload is safest for now to refresh the 'Available' list on bracket page)
                        location.reload()
                    }else if(resp.status == 'failed' && resp.msg){
                        var el = $('<div>')
                            el.addClass("alert alert-danger err-msg").text(resp.msg)
                            _this.prepend(el)
                            el.show('slow')
                            $("html, body").animate({ scrollTop: 0 }, "fast");
                    }else{
                        alert_toast("An error occured",'error');
                        console.log(resp)
                    }
                    end_loader()
                }
            })
        })
    })
</script>
