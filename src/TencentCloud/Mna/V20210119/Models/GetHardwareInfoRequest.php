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
 * GetHardwareInfo请求参数结构体
 *
 * @method string getVendor() 获取<p>厂商名称</p>
 * @method void setVendor(string $Vendor) 设置<p>厂商名称</p>
 * @method string getSN() 获取<p>设备SN序列号</p>
 * @method void setSN(string $SN) 设置<p>设备SN序列号</p>
 */
class GetHardwareInfoRequest extends AbstractModel
{
    /**
     * @var string <p>厂商名称</p>
     */
    public $Vendor;

    /**
     * @var string <p>设备SN序列号</p>
     */
    public $SN;

    /**
     * @param string $Vendor <p>厂商名称</p>
     * @param string $SN <p>设备SN序列号</p>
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
        if (array_key_exists("Vendor",$param) and $param["Vendor"] !== null) {
            $this->Vendor = $param["Vendor"];
        }

        if (array_key_exists("SN",$param) and $param["SN"] !== null) {
            $this->SN = $param["SN"];
        }
    }
}
