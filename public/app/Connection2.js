var Connection2 = (function(){

  function Connection2(url) {

      this.open = false;

      this.socket = new WebSocket("wss://sehatindonesia.id/wss");
      this.setupConnectionEvents();
    }

  Connection2.prototype = {
    setupConnectionEvents : function () {
          var self = this;

          self.socket.onopen = function(evt) { self.connectionOpen(evt); };
          self.socket.onmessage = function(evt) { self.connectionMessage(evt); };
          self.socket.onclose = function(evt) { self.connectionClose(evt); };
      },

      connectionOpen : function(evt){
          this.open = true;
          this.addSystemMessage("Connected");
    },
      connectionMessage : function(evt){

          var data = JSON.parse(evt.data);
                
          this.addChatMessage(data.msg);
      },
      connectionClose : function(evt){
          this.open = false;
          this.addSystemMessage("Disconnected");
      },

      sendMsg : function(message){
        console.log(message)
          this.socket.send(JSON.stringify({
              msg : message
          }));
      },
      addChatMessage : function(data){
       // console.log('tes'+data.broadType)
        switch(data.broadType){
          case Broadcast.POST : this.addNewPost(data); break;
          case 'panggilAntrian' : this.changeAntri(data); break;
          case 'changeBox' : this.changeAntri(data); break;
          default : console.log("nothing to do");
        }
      },
      changeAntri : function(data){
        var newPost = data.data[0];
        
        nourut = "<span>"+ newPost.nourut + "</span>";

        poli = "<span>"+ newPost.nama_poli.toUpperCase() + " - </span>";

        dokter = "<span>"+ newPost.nama_dokter +"</span>";
        $("#nourut"+newPost.pkmid).html(nourut);
        $("#poli"+newPost.pkmid).html(poli);
        $("#dokter"+newPost.pkmid).html(dokter);

        this.changeBox(newPost);

       // $("#poli_pkm"+newPost.pkmid).html(poli);
        //console.log(poli);
      },
      changeBox : function(newPost){
        action = newPost.base+"adm-pendaftaran/antrian/daftar_antri/";
        $.post(action,{}, function(data, status){
          var result = JSON.parse(data); 
          //console.log(result);
          if(result.data.length>0){
            $("#poli_pkm"+newPost.pkmid).html('');
            
            var box = '';
            result.data.forEach(function(value) {
                //console.log(value);
                box+='<div class="col-lg-2 col-md-6 mt-4"><div class="card text-danger bg-light list-antrian-poli" ><div class="card-header text-center" id="box_poli_'+newPost.pkmid+'_'+value.poliId+'">'+value.poliName+'</div><div class="card-body text-center"><div class="nomor-dokter-aktif" id="box_nourut_'+newPost.pkmid+'_'+value.poliId+'">'+value.currentQueue+'</div><div><button class="btn btn-danger text-center" id="box_dokter_'+newPost.pkmid+'_'+value.poliId+'">'+value.doctorName+'</button> </div></div> </div></div>';
                
            });
            showbox ='<div class="row">'+box+'</div>'; 
            $("#poli_pkm"+newPost.pkmid).html(showbox);
          }
        });
      },

    
      addNewPost : function(data){
      
        var newPost = data.data;

        newHtml = "<div>"+
                "<span> "+ newPost.postText + "</span>" +
                "</div>";

        $("#messages").prepend(newHtml);
      },
    
      addSystemMessage : function(msg){
          // this.chatwindow.innerHTML += "<p>" + msg + "</p>";
      }
    };

    return Connection2;

})();
