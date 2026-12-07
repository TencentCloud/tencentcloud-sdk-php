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
namespace TencentCloud\Hai\V20230812\Models;
use TencentCloud\Common\AbstractModel;

/**
 * RenewInferService请求参数结构体
 *
 * @method string getServiceId() 获取<p>服务ID</p>
 * @method void setServiceId(string $ServiceId) 设置<p>服务ID</p>
 * @method ServiceChargePrepaid getServiceChargePrepaid() 获取<p>包年包月续费参数</p>
 * @method void setServiceChargePrepaid(ServiceChargePrepaid $ServiceChargePrepaid) 设置<p>包年包月续费参数</p>
 */
class RenewInferServiceRequest extends AbstractModel
{
    /**
     * @var string <p>服务ID</p>
     */
    public $ServiceId;

    /**
     * @var ServiceChargePrepaid <p>包年包月续费参数</p>
     */
    public $ServiceChargePrepaid;

    /**
     * @param string $ServiceId <p>服务ID</p>
     * @param ServiceChargePrepaid $ServiceChargePrepaid <p>包年包月续费参数</p>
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
        if (array_key_exists("ServiceId",$param) and $param["ServiceId"] !== null) {
            $this->ServiceId = $param["ServiceId"];
        }

        if (array_key_exists("ServiceChargePrepaid",$param) and $param["ServiceChargePrepaid"] !== null) {
            $this->ServiceChargePrepaid = new ServiceChargePrepaid();
            $this->ServiceChargePrepaid->deserialize($param["ServiceChargePrepaid"]);
        }
    }
}
