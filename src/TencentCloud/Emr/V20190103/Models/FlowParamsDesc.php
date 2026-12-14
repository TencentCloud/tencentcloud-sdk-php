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
namespace TencentCloud\Emr\V20190103\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 任务参数描述
 *
 * @method string getPKey() 获取<p>参数key</p>
 * @method void setPKey(string $PKey) 设置<p>参数key</p>
 * @method string getPValue() 获取<p>参数value</p>
 * @method void setPValue(string $PValue) 设置<p>参数value</p>
 * @method string getTips() 获取<p>提示信息</p>
 * @method void setTips(string $Tips) 设置<p>提示信息</p>
 */
class FlowParamsDesc extends AbstractModel
{
    /**
     * @var string <p>参数key</p>
     */
    public $PKey;

    /**
     * @var string <p>参数value</p>
     */
    public $PValue;

    /**
     * @var string <p>提示信息</p>
     */
    public $Tips;

    /**
     * @param string $PKey <p>参数key</p>
     * @param string $PValue <p>参数value</p>
     * @param string $Tips <p>提示信息</p>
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
        if (array_key_exists("PKey",$param) and $param["PKey"] !== null) {
            $this->PKey = $param["PKey"];
        }

        if (array_key_exists("PValue",$param) and $param["PValue"] !== null) {
            $this->PValue = $param["PValue"];
        }

        if (array_key_exists("Tips",$param) and $param["Tips"] !== null) {
            $this->Tips = $param["Tips"];
        }
    }
}
