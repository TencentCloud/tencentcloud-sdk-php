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
 * DescribePostPayStatus请求参数结构体
 *
 * @method array getModuleList() 获取后付费模块列表。单次请求支持 1～100 项，重复项自动去重。
枚举值：
COS_AUDIT_POST：对象存储异常检测后付费
SKILL_SCAN_POST：Skill 安全检测后付费
CONTAINER_POST：容器安全弹性扩容后付费
CWP_POST：主机安全弹性扩容后付费
 * @method void setModuleList(array $ModuleList) 设置后付费模块列表。单次请求支持 1～100 项，重复项自动去重。
枚举值：
COS_AUDIT_POST：对象存储异常检测后付费
SKILL_SCAN_POST：Skill 安全检测后付费
CONTAINER_POST：容器安全弹性扩容后付费
CWP_POST：主机安全弹性扩容后付费
 */
class DescribePostPayStatusRequest extends AbstractModel
{
    /**
     * @var array 后付费模块列表。单次请求支持 1～100 项，重复项自动去重。
枚举值：
COS_AUDIT_POST：对象存储异常检测后付费
SKILL_SCAN_POST：Skill 安全检测后付费
CONTAINER_POST：容器安全弹性扩容后付费
CWP_POST：主机安全弹性扩容后付费
     */
    public $ModuleList;

    /**
     * @param array $ModuleList 后付费模块列表。单次请求支持 1～100 项，重复项自动去重。
枚举值：
COS_AUDIT_POST：对象存储异常检测后付费
SKILL_SCAN_POST：Skill 安全检测后付费
CONTAINER_POST：容器安全弹性扩容后付费
CWP_POST：主机安全弹性扩容后付费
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
        if (array_key_exists("ModuleList",$param) and $param["ModuleList"] !== null) {
            $this->ModuleList = $param["ModuleList"];
        }
    }
}
