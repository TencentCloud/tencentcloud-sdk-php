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
 * 后付费资源信息
 *
 * @method string getModule() 获取后付费模块
枚举值：
COS_AUDIT_POST：对象存储异常检测后付费
SKILL_SCAN_POST：Skill 安全检测后付费
CONTAINER_POST：容器安全弹性扩容后付费
CWP_POST：主机安全弹性扩容后付费
 * @method void setModule(string $Module) 设置后付费模块
枚举值：
COS_AUDIT_POST：对象存储异常检测后付费
SKILL_SCAN_POST：Skill 安全检测后付费
CONTAINER_POST：容器安全弹性扩容后付费
CWP_POST：主机安全弹性扩容后付费
 * @method string getStatus() 获取后付费资源状态
枚举值：
NOT_OPENED：未开通
NORMAL：正常
ISOLATED：隔离
 * @method void setStatus(string $Status) 设置后付费资源状态
枚举值：
NOT_OPENED：未开通
NORMAL：正常
ISOLATED：隔离
 * @method string getResourceId() 获取后付费资源 ID。未开通时为空字符串。
 * @method void setResourceId(string $ResourceId) 设置后付费资源 ID。未开通时为空字符串。
 * @method string getBeginTime() 获取资源开始时间。无资源或开始时间为空时返回 1970-01-01T00:00:00Z。
参数格式：YYYY-MM-DDTHH:mm:ssZ（ISO8601格式）
 * @method void setBeginTime(string $BeginTime) 设置资源开始时间。无资源或开始时间为空时返回 1970-01-01T00:00:00Z。
参数格式：YYYY-MM-DDTHH:mm:ssZ（ISO8601格式）
 * @method array getInquireKeys() 获取该资源当前已开通的计费项，正常与隔离状态均返回；未开通时为空数组。
后付费购买不限制计费项，是否生效取决于是否包含与预付费配置对应的预期项，可据此判断是否需要变配。
 * @method void setInquireKeys(array $InquireKeys) 设置该资源当前已开通的计费项，正常与隔离状态均返回；未开通时为空数组。
后付费购买不限制计费项，是否生效取决于是否包含与预付费配置对应的预期项，可据此判断是否需要变配。
 */
class PostPayResourceInfo extends AbstractModel
{
    /**
     * @var string 后付费模块
枚举值：
COS_AUDIT_POST：对象存储异常检测后付费
SKILL_SCAN_POST：Skill 安全检测后付费
CONTAINER_POST：容器安全弹性扩容后付费
CWP_POST：主机安全弹性扩容后付费
     */
    public $Module;

    /**
     * @var string 后付费资源状态
枚举值：
NOT_OPENED：未开通
NORMAL：正常
ISOLATED：隔离
     */
    public $Status;

    /**
     * @var string 后付费资源 ID。未开通时为空字符串。
     */
    public $ResourceId;

    /**
     * @var string 资源开始时间。无资源或开始时间为空时返回 1970-01-01T00:00:00Z。
参数格式：YYYY-MM-DDTHH:mm:ssZ（ISO8601格式）
     */
    public $BeginTime;

    /**
     * @var array 该资源当前已开通的计费项，正常与隔离状态均返回；未开通时为空数组。
后付费购买不限制计费项，是否生效取决于是否包含与预付费配置对应的预期项，可据此判断是否需要变配。
     */
    public $InquireKeys;

    /**
     * @param string $Module 后付费模块
枚举值：
COS_AUDIT_POST：对象存储异常检测后付费
SKILL_SCAN_POST：Skill 安全检测后付费
CONTAINER_POST：容器安全弹性扩容后付费
CWP_POST：主机安全弹性扩容后付费
     * @param string $Status 后付费资源状态
枚举值：
NOT_OPENED：未开通
NORMAL：正常
ISOLATED：隔离
     * @param string $ResourceId 后付费资源 ID。未开通时为空字符串。
     * @param string $BeginTime 资源开始时间。无资源或开始时间为空时返回 1970-01-01T00:00:00Z。
参数格式：YYYY-MM-DDTHH:mm:ssZ（ISO8601格式）
     * @param array $InquireKeys 该资源当前已开通的计费项，正常与隔离状态均返回；未开通时为空数组。
后付费购买不限制计费项，是否生效取决于是否包含与预付费配置对应的预期项，可据此判断是否需要变配。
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
        if (array_key_exists("Module",$param) and $param["Module"] !== null) {
            $this->Module = $param["Module"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("BeginTime",$param) and $param["BeginTime"] !== null) {
            $this->BeginTime = $param["BeginTime"];
        }

        if (array_key_exists("InquireKeys",$param) and $param["InquireKeys"] !== null) {
            $this->InquireKeys = $param["InquireKeys"];
        }
    }
}
