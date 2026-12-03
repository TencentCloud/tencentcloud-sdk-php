<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Iss\V20230517\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 云录像回放url
 *
 * @method string getHls() 获取<p>hls回放url</p>
 * @method void setHls(string $Hls) 设置<p>hls回放url</p>
 * @method string getFlv() 获取<p>flv播放地址</p>
 * @method void setFlv(string $Flv) 设置<p>flv播放地址</p>
 */
class RecordPlaybackUrl extends AbstractModel
{
    /**
     * @var string <p>hls回放url</p>
     */
    public $Hls;

    /**
     * @var string <p>flv播放地址</p>
     */
    public $Flv;

    /**
     * @param string $Hls <p>hls回放url</p>
     * @param string $Flv <p>flv播放地址</p>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("Hls",$param) and $param["Hls"] !== null) {
            $this->Hls = $param["Hls"];
        }

        if (array_key_exists("Flv",$param) and $param["Flv"] !== null) {
            $this->Flv = $param["Flv"];
        }
    }
}
