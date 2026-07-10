<div id="<?php echo $eid; ?>" class="modal fade show" style="display:block" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Upload Media</h5>
                <button type="button" class="btn-close" data-mdb-dismiss="modal" onclick="return cancelloader()"
                    aria-label="Close"></button>
            </div>
            <nav>
                <div class="nav nav-tabs" id="nav-tab" role="tablist"><button class="nav-link active"
                        id="nav-upload-tab" data-bs-toggle="tab" data-bs-target="#nav-upload" type="button" role="tab"
                        aria-controls="nav-upload" aria-selected="true">Upload</button>
                    <button class="nav-link" id="nav-library-tab" data-bs-toggle="tab" data-bs-target="#nav-library"
                        type="button" role="tab" aria-controls="nav-library" aria-selected="false">Media
                        Library</button>
                </div>
            </nav>
            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-upload" role="tabpanel" aria-labelledby="nav-upload-tab">
                    <form id="image-upload-form" action="" method="post">
                        <div class="modal-body">
                            <div id="targetLayer">
                                <div class="media-file">Media Preview
                                </div>
                                <div class="progress">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated"
                                        role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"
                                        style="width: 0%;">
                                    </div>
                                </div>
                                <div id="uploadStatus">
                                </div>
                            </div>
                            <div class="input-group mb-3"><input type="file" name="file[]" required=""
                                    class="form-control" id="customFile" multiple><button type="submit" value="Upload"
                                    class="btn btn-primary">Upload</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="tab-pane fade" id="nav-library" role="tabpanel" aria-labelledby="nav-library-tab">
                    <div id="mediaList">
                        <?php $data_query = $this->sis_query_args("SELECT * FROM `media` ORDER BY id DESC LIMIT 30");
                        while($row = $data_query->fetch_assoc()) {
                            echo '<div class="libmedia">';
                            echo '<div class="media-file"><input type="checkbox" name="media" class="mediacheck" id="media'.$row['id'].'" />';
                            echo '<label for="media'.$row['id'].'"><img class="media'.$row['id'].'" src="'.SITEURL.$row['location'].'.'.$row['type'].'" data-id="'.$row['id'].'" data-src="'.SITEURL.$row['location'].'.'.$row['type'].'" />';
                            echo '<span class="cover-checkbox"><i class="fas fa-check"></i></span>';
                            echo '</label></div>';
                            echo '<div class="info">'.$row['title'].'</div>';
                            echo '<div class="ext">'.SITEURL.$row['location'].'.'.$row['type'].'</div>';
                            echo '</div>';
                        } ?>
                    </div>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-mdb-dismiss="modal"
                    onclick="return cancelloader()">Close</button><button type="button"
                    class="btn btn-primary savechange"
                    onclick='return useimagemultiple("<?php echo $eid; ?>")'>Use</button>
            </div>
        </div>
    </div>
</div>