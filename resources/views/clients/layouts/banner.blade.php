<div id="banner" class="col-md-12">
            <div class="container">
                <div class="row">
                    <h1 id="slogan" class="text-center">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Recusandae quod, modi at  culpa nihil. Amet?</h1>
                    <div class="col-md-3"></div>
                    <div class="col-md-6">
                        <form action="{{ url('/search') }}" method="GET" id="form-search" class="d-flex">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="text" name="key-search" placeholder="Search..." id="txt-search" class="form-control">
                            <button type="button" id="btn-search" class="btn btn-warning"><i class="fa fa-search"></i></button>
                        </form>
                    </div>
                    <div class="col-md-3"></div>
                </div>
            </div>
        </div>