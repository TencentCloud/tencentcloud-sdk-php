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
namespace TencentCloud\Tcb\V20180608\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 资源监控曲线返回数据
 *
 * @method string getResourceID() 获取<p>资源id</p>
 * @method void setResourceID(string $ResourceID) 设置<p>资源id</p>
 * @method string getSubresourceID() 获取<p>子资源id</p>
 * @method void setSubresourceID(string $SubresourceID) 设置<p>子资源id</p>
 * @method array getValues() 获取<p>监控曲线数值列表</p>
 * @method void setValues(array $Values) 设置<p>监控曲线数值列表</p>
 * @method array getTime() 获取<p>监控曲线对应的时间戳列表</p>
 * @method void setTime(array $Time) 设置<p>监控曲线对应的时间戳列表</p>
 */
class CurveDataItem extends AbstractModel
{
    /**
     * @var string <p>资源id</p>
     */
    public $ResourceID;

    /**
     * @var string <p>子资源id</p>
     */
    public $SubresourceID;

    /**
     * @var array <p>监控曲线数值列表</p>
     */
    public $Values;

    /**
     * @var array <p>监控曲线对应的时间戳列表</p>
     */
    public $Time;

    /**
     * @param string $ResourceID <p>资源id</p>
     * @param string $SubresourceID <p>子资源id</p>
     * @param array $Values <p>监控曲线数值列表</p>
     * @param array $Time <p>监控曲线对应的时间戳列表</p>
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
        if (array_key_exists("ResourceID",$param) and $param["ResourceID"] !== null) {
            $this->ResourceID = $param["ResourceID"];
        }

        if (array_key_exists("SubresourceID",$param) and $param["SubresourceID"] !== null) {
            $this->SubresourceID = $param["SubresourceID"];
        }

        if (array_key_exists("Values",$param) and $param["Values"] !== null) {
            $this->Values = $param["Values"];
        }

        if (array_key_exists("Time",$param) and $param["Time"] !== null) {
            $this->Time = $param["Time"];
        }
    }
}
