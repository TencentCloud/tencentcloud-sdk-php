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
namespace TencentCloud\Mna\V20210119\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 设备详细信息
 *
 * @method DeviceBaseInfo getDeviceBaseInfo() 获取<p>设备基本信息</p>
 * @method void setDeviceBaseInfo(DeviceBaseInfo $DeviceBaseInfo) 设置<p>设备基本信息</p>
 * @method array getDeviceNetInfo() 获取<p>设备网络信息</p>
 * @method void setDeviceNetInfo(array $DeviceNetInfo) 设置<p>设备网络信息</p>
 * @method string getGatewaySite() 获取<p>聚合服务器地址</p>
 * @method void setGatewaySite(string $GatewaySite) 设置<p>聚合服务器地址</p>
 * @method float getBusinessDownRate() 获取<p>业务下行速率</p><p>单位：bps</p>
 * @method void setBusinessDownRate(float $BusinessDownRate) 设置<p>业务下行速率</p><p>单位：bps</p>
 * @method float getBusinessUpRate() 获取<p>业务上行速率</p><p>单位：bps</p>
 * @method void setBusinessUpRate(float $BusinessUpRate) 设置<p>业务上行速率</p><p>单位：bps</p>
 */
class DeviceDetails extends AbstractModel
{
    /**
     * @var DeviceBaseInfo <p>设备基本信息</p>
     */
    public $DeviceBaseInfo;

    /**
     * @var array <p>设备网络信息</p>
     */
    public $DeviceNetInfo;

    /**
     * @var string <p>聚合服务器地址</p>
     */
    public $GatewaySite;

    /**
     * @var float <p>业务下行速率</p><p>单位：bps</p>
     */
    public $BusinessDownRate;

    /**
     * @var float <p>业务上行速率</p><p>单位：bps</p>
     */
    public $BusinessUpRate;

    /**
     * @param DeviceBaseInfo $DeviceBaseInfo <p>设备基本信息</p>
     * @param array $DeviceNetInfo <p>设备网络信息</p>
     * @param string $GatewaySite <p>聚合服务器地址</p>
     * @param float $BusinessDownRate <p>业务下行速率</p><p>单位：bps</p>
     * @param float $BusinessUpRate <p>业务上行速率</p><p>单位：bps</p>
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
        if (array_key_exists("DeviceBaseInfo",$param) and $param["DeviceBaseInfo"] !== null) {
            $this->DeviceBaseInfo = new DeviceBaseInfo();
            $this->DeviceBaseInfo->deserialize($param["DeviceBaseInfo"]);
        }

        if (array_key_exists("DeviceNetInfo",$param) and $param["DeviceNetInfo"] !== null) {
            $this->DeviceNetInfo = [];
            foreach ($param["DeviceNetInfo"] as $key => $value){
                $obj = new DeviceNetInfo();
                $obj->deserialize($value);
                array_push($this->DeviceNetInfo, $obj);
            }
        }

        if (array_key_exists("GatewaySite",$param) and $param["GatewaySite"] !== null) {
            $this->GatewaySite = $param["GatewaySite"];
        }

        if (array_key_exists("BusinessDownRate",$param) and $param["BusinessDownRate"] !== null) {
            $this->BusinessDownRate = $param["BusinessDownRate"];
        }

        if (array_key_exists("BusinessUpRate",$param) and $param["BusinessUpRate"] !== null) {
            $this->BusinessUpRate = $param["BusinessUpRate"];
        }
    }
}
