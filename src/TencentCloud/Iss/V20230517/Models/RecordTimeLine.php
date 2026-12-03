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
 * 云录像时间片段
 *
 * @method integer getBegin() 获取<p>时间片段开始时间，UTC秒数，例如：1662114146</p>
 * @method void setBegin(integer $Begin) 设置<p>时间片段开始时间，UTC秒数，例如：1662114146</p>
 * @method integer getEnd() 获取<p>时间片段结束时间，UTC秒数，例如：1662114146</p>
 * @method void setEnd(integer $End) 设置<p>时间片段结束时间，UTC秒数，例如：1662114146</p>
 * @method string getHlsUrl() 获取<p>对应时间片段的hls播放url</p>
 * @method void setHlsUrl(string $HlsUrl) 设置<p>对应时间片段的hls播放url</p>
 * @method string getFlvUrl() 获取<p>对应时间片段的flv播放url</p>
 * @method void setFlvUrl(string $FlvUrl) 设置<p>对应时间片段的flv播放url</p>
 */
class RecordTimeLine extends AbstractModel
{
    /**
     * @var integer <p>时间片段开始时间，UTC秒数，例如：1662114146</p>
     */
    public $Begin;

    /**
     * @var integer <p>时间片段结束时间，UTC秒数，例如：1662114146</p>
     */
    public $End;

    /**
     * @var string <p>对应时间片段的hls播放url</p>
     */
    public $HlsUrl;

    /**
     * @var string <p>对应时间片段的flv播放url</p>
     */
    public $FlvUrl;

    /**
     * @param integer $Begin <p>时间片段开始时间，UTC秒数，例如：1662114146</p>
     * @param integer $End <p>时间片段结束时间，UTC秒数，例如：1662114146</p>
     * @param string $HlsUrl <p>对应时间片段的hls播放url</p>
     * @param string $FlvUrl <p>对应时间片段的flv播放url</p>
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
        if (array_key_exists("Begin",$param) and $param["Begin"] !== null) {
            $this->Begin = $param["Begin"];
        }

        if (array_key_exists("End",$param) and $param["End"] !== null) {
            $this->End = $param["End"];
        }

        if (array_key_exists("HlsUrl",$param) and $param["HlsUrl"] !== null) {
            $this->HlsUrl = $param["HlsUrl"];
        }

        if (array_key_exists("FlvUrl",$param) and $param["FlvUrl"] !== null) {
            $this->FlvUrl = $param["FlvUrl"];
        }
    }
}
