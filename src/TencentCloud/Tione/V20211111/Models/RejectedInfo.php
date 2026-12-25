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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CVM节点被拒绝纳管的原因
 *
 * @method string getCode() 获取CVM节点被拒绝纳管的原因类型
 * @method void setCode(string $Code) 设置CVM节点被拒绝纳管的原因类型
 * @method string getReason() 获取CVM节点被拒绝纳管的具体原因信息
 * @method void setReason(string $Reason) 设置CVM节点被拒绝纳管的具体原因信息
 */
class RejectedInfo extends AbstractModel
{
    /**
     * @var string CVM节点被拒绝纳管的原因类型
     */
    public $Code;

    /**
     * @var string CVM节点被拒绝纳管的具体原因信息
     */
    public $Reason;

    /**
     * @param string $Code CVM节点被拒绝纳管的原因类型
     * @param string $Reason CVM节点被拒绝纳管的具体原因信息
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
        if (array_key_exists("Code",$param) and $param["Code"] !== null) {
            $this->Code = $param["Code"];
        }

        if (array_key_exists("Reason",$param) and $param["Reason"] !== null) {
            $this->Reason = $param["Reason"];
        }
    }
}
