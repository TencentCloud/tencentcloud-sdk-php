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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 漏洞修复项，指定一个漏洞或KB补丁及其目标主机
 *
 * @method array getInstanceIds() 获取需要修复的主机实例ID列表
入参限制：单项最多3000个实例ID
 * @method void setInstanceIds(array $InstanceIds) 设置需要修复的主机实例ID列表
入参限制：单项最多3000个实例ID
 * @method integer getVulId() 获取漏洞ID，与KBId二选一
 * @method void setVulId(integer $VulId) 设置漏洞ID，与KBId二选一
 * @method integer getKBId() 获取KB补丁ID，与VulId二选一
 * @method void setKBId(integer $KBId) 设置KB补丁ID，与VulId二选一
 */
class VulFixItem extends AbstractModel
{
    /**
     * @var array 需要修复的主机实例ID列表
入参限制：单项最多3000个实例ID
     */
    public $InstanceIds;

    /**
     * @var integer 漏洞ID，与KBId二选一
     */
    public $VulId;

    /**
     * @var integer KB补丁ID，与VulId二选一
     */
    public $KBId;

    /**
     * @param array $InstanceIds 需要修复的主机实例ID列表
入参限制：单项最多3000个实例ID
     * @param integer $VulId 漏洞ID，与KBId二选一
     * @param integer $KBId KB补丁ID，与VulId二选一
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
        if (array_key_exists("InstanceIds",$param) and $param["InstanceIds"] !== null) {
            $this->InstanceIds = $param["InstanceIds"];
        }

        if (array_key_exists("VulId",$param) and $param["VulId"] !== null) {
            $this->VulId = $param["VulId"];
        }

        if (array_key_exists("KBId",$param) and $param["KBId"] !== null) {
            $this->KBId = $param["KBId"];
        }
    }
}
