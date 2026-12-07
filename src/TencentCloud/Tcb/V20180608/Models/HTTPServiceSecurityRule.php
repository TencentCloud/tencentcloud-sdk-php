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
 * HTTPServiceSecurityRule 安全规则条目
 *
 * @method string getDescription() 获取<p>前端自定义描述，最多 128 字节</p>
 * @method void setDescription(string $Description) 设置<p>前端自定义描述，最多 128 字节</p>
 * @method boolean getEnable() 获取<p>规则开关：nil/true 启用，false 禁用</p>
 * @method void setEnable(boolean $Enable) 设置<p>规则开关：nil/true 启用，false 禁用</p>
 * @method string getRuleType() 获取<p>规则类型</p><p>枚举值：</p><ul><li>BASIC： 基础防护</li><li>PRECISE： 精确匹配防护</li></ul><p>默认值：BASIC</p>
 * @method void setRuleType(string $RuleType) 设置<p>规则类型</p><p>枚举值：</p><ul><li>BASIC： 基础防护</li><li>PRECISE： 精确匹配防护</li></ul><p>默认值：BASIC</p>
 * @method string getAction() 获取<p>处置动作</p><p>枚举值：</p><ul><li>DENY： 拦截</li><li>OBSERVE： 观察</li><li>ALLOW： 放行</li></ul><p>默认值：DENY</p>
 * @method void setAction(string $Action) 设置<p>处置动作</p><p>枚举值：</p><ul><li>DENY： 拦截</li><li>OBSERVE： 观察</li><li>ALLOW： 放行</li></ul><p>默认值：DENY</p>
 * @method integer getPriority() 获取<p>规则优先级，仅 PRECISE 支持 Priority，数值越小优先级越高；同优先级按动作顺序 OBSERVE&gt;ALLOW&gt;DENY</p><p>取值范围：[0, 100]</p><p>默认值：0</p>
 * @method void setPriority(integer $Priority) 设置<p>规则优先级，仅 PRECISE 支持 Priority，数值越小优先级越高；同优先级按动作顺序 OBSERVE&gt;ALLOW&gt;DENY</p><p>取值范围：[0, 100]</p><p>默认值：0</p>
 * @method array getConditions() 获取<p>基础防护与精确匹配统一条件结构；BASIC 仅允许 1 条，PRECISE 最多 20 条</p>
 * @method void setConditions(array $Conditions) 设置<p>基础防护与精确匹配统一条件结构；BASIC 仅允许 1 条，PRECISE 最多 20 条</p>
 */
class HTTPServiceSecurityRule extends AbstractModel
{
    /**
     * @var string <p>前端自定义描述，最多 128 字节</p>
     */
    public $Description;

    /**
     * @var boolean <p>规则开关：nil/true 启用，false 禁用</p>
     */
    public $Enable;

    /**
     * @var string <p>规则类型</p><p>枚举值：</p><ul><li>BASIC： 基础防护</li><li>PRECISE： 精确匹配防护</li></ul><p>默认值：BASIC</p>
     */
    public $RuleType;

    /**
     * @var string <p>处置动作</p><p>枚举值：</p><ul><li>DENY： 拦截</li><li>OBSERVE： 观察</li><li>ALLOW： 放行</li></ul><p>默认值：DENY</p>
     */
    public $Action;

    /**
     * @var integer <p>规则优先级，仅 PRECISE 支持 Priority，数值越小优先级越高；同优先级按动作顺序 OBSERVE&gt;ALLOW&gt;DENY</p><p>取值范围：[0, 100]</p><p>默认值：0</p>
     */
    public $Priority;

    /**
     * @var array <p>基础防护与精确匹配统一条件结构；BASIC 仅允许 1 条，PRECISE 最多 20 条</p>
     */
    public $Conditions;

    /**
     * @param string $Description <p>前端自定义描述，最多 128 字节</p>
     * @param boolean $Enable <p>规则开关：nil/true 启用，false 禁用</p>
     * @param string $RuleType <p>规则类型</p><p>枚举值：</p><ul><li>BASIC： 基础防护</li><li>PRECISE： 精确匹配防护</li></ul><p>默认值：BASIC</p>
     * @param string $Action <p>处置动作</p><p>枚举值：</p><ul><li>DENY： 拦截</li><li>OBSERVE： 观察</li><li>ALLOW： 放行</li></ul><p>默认值：DENY</p>
     * @param integer $Priority <p>规则优先级，仅 PRECISE 支持 Priority，数值越小优先级越高；同优先级按动作顺序 OBSERVE&gt;ALLOW&gt;DENY</p><p>取值范围：[0, 100]</p><p>默认值：0</p>
     * @param array $Conditions <p>基础防护与精确匹配统一条件结构；BASIC 仅允许 1 条，PRECISE 最多 20 条</p>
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
        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Enable",$param) and $param["Enable"] !== null) {
            $this->Enable = $param["Enable"];
        }

        if (array_key_exists("RuleType",$param) and $param["RuleType"] !== null) {
            $this->RuleType = $param["RuleType"];
        }

        if (array_key_exists("Action",$param) and $param["Action"] !== null) {
            $this->Action = $param["Action"];
        }

        if (array_key_exists("Priority",$param) and $param["Priority"] !== null) {
            $this->Priority = $param["Priority"];
        }

        if (array_key_exists("Conditions",$param) and $param["Conditions"] !== null) {
            $this->Conditions = [];
            foreach ($param["Conditions"] as $key => $value){
                $obj = new HTTPServiceSecurityRuleCondition();
                $obj->deserialize($value);
                array_push($this->Conditions, $obj);
            }
        }
    }
}
