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
namespace TencentCloud\Cloudapp\V20220530\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 按量计费开通信息
 *
 * @method string getDosageType() 获取<p>推量参数</p>
 * @method void setDosageType(string $DosageType) 设置<p>推量参数</p>
 * @method string getStatus() 获取<p>按量计费项状态</p>
 * @method void setStatus(string $Status) 设置<p>按量计费项状态</p>
 * @method string getActivationDate() 获取<p>按量计费项激活时间</p><p>参数格式：2025-11-28T18:10:00+08:00</p>
 * @method void setActivationDate(string $ActivationDate) 设置<p>按量计费项激活时间</p><p>参数格式：2025-11-28T18:10:00+08:00</p>
 * @method string getDeactivationDate() 获取<p>按量计费项失活时间</p><p>参数格式：2025-11-28T18:10:00+08:00</p>
 * @method void setDeactivationDate(string $DeactivationDate) 设置<p>按量计费项失活时间</p><p>参数格式：2025-11-28T18:10:00+08:00</p>
 */
class DosageInfo extends AbstractModel
{
    /**
     * @var string <p>推量参数</p>
     */
    public $DosageType;

    /**
     * @var string <p>按量计费项状态</p>
     */
    public $Status;

    /**
     * @var string <p>按量计费项激活时间</p><p>参数格式：2025-11-28T18:10:00+08:00</p>
     */
    public $ActivationDate;

    /**
     * @var string <p>按量计费项失活时间</p><p>参数格式：2025-11-28T18:10:00+08:00</p>
     */
    public $DeactivationDate;

    /**
     * @param string $DosageType <p>推量参数</p>
     * @param string $Status <p>按量计费项状态</p>
     * @param string $ActivationDate <p>按量计费项激活时间</p><p>参数格式：2025-11-28T18:10:00+08:00</p>
     * @param string $DeactivationDate <p>按量计费项失活时间</p><p>参数格式：2025-11-28T18:10:00+08:00</p>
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
        if (array_key_exists("DosageType",$param) and $param["DosageType"] !== null) {
            $this->DosageType = $param["DosageType"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("ActivationDate",$param) and $param["ActivationDate"] !== null) {
            $this->ActivationDate = $param["ActivationDate"];
        }

        if (array_key_exists("DeactivationDate",$param) and $param["DeactivationDate"] !== null) {
            $this->DeactivationDate = $param["DeactivationDate"];
        }
    }
}
