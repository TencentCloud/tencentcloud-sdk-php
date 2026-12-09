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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 数据库探测信息
 *
 * @method string getVersion() 获取<p>探测到的数据库服务端版本</p>
 * @method void setVersion(string $Version) 设置<p>探测到的数据库服务端版本</p>
 * @method integer getLatencyMs() 获取<p>本次探测的连接耗时（毫秒）</p>
 * @method void setLatencyMs(integer $LatencyMs) 设置<p>本次探测的连接耗时（毫秒）</p>
 */
class AIGWAISourceProbeInfo extends AbstractModel
{
    /**
     * @var string <p>探测到的数据库服务端版本</p>
     */
    public $Version;

    /**
     * @var integer <p>本次探测的连接耗时（毫秒）</p>
     */
    public $LatencyMs;

    /**
     * @param string $Version <p>探测到的数据库服务端版本</p>
     * @param integer $LatencyMs <p>本次探测的连接耗时（毫秒）</p>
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
        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("LatencyMs",$param) and $param["LatencyMs"] !== null) {
            $this->LatencyMs = $param["LatencyMs"];
        }
    }
}
