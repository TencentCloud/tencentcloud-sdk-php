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
namespace TencentCloud\Iotexplorer\V20190423\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 规则信息
 *
 * @method string getRuleName() 获取<p>规则名称</p>
 * @method void setRuleName(string $RuleName) 设置<p>规则名称</p>
 * @method string getDescription() 获取<p>规则描述</p>
 * @method void setDescription(string $Description) 设置<p>规则描述</p>
 * @method integer getCreatedAt() 获取<p>创建时间</p>
 * @method void setCreatedAt(integer $CreatedAt) 设置<p>创建时间</p>
 * @method boolean getRuleDisabled() 获取<p>规则是否禁用</p>
 * @method void setRuleDisabled(boolean $RuleDisabled) 设置<p>规则是否禁用</p>
 * @method string getInstanceId() 获取<p>实例id</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例id</p>
 */
class TopicRuleInfo extends AbstractModel
{
    /**
     * @var string <p>规则名称</p>
     */
    public $RuleName;

    /**
     * @var string <p>规则描述</p>
     */
    public $Description;

    /**
     * @var integer <p>创建时间</p>
     */
    public $CreatedAt;

    /**
     * @var boolean <p>规则是否禁用</p>
     */
    public $RuleDisabled;

    /**
     * @var string <p>实例id</p>
     */
    public $InstanceId;

    /**
     * @param string $RuleName <p>规则名称</p>
     * @param string $Description <p>规则描述</p>
     * @param integer $CreatedAt <p>创建时间</p>
     * @param boolean $RuleDisabled <p>规则是否禁用</p>
     * @param string $InstanceId <p>实例id</p>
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
        if (array_key_exists("RuleName",$param) and $param["RuleName"] !== null) {
            $this->RuleName = $param["RuleName"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("CreatedAt",$param) and $param["CreatedAt"] !== null) {
            $this->CreatedAt = $param["CreatedAt"];
        }

        if (array_key_exists("RuleDisabled",$param) and $param["RuleDisabled"] !== null) {
            $this->RuleDisabled = $param["RuleDisabled"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }
    }
}
