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
 * TopicRule结构
 *
 * @method string getRuleName() 获取<p>规则名称。</p>
 * @method void setRuleName(string $RuleName) 设置<p>规则名称。</p>
 * @method string getSql() 获取<p>规则的SQL语句，如： SELECT * FROM &#39;pid/dname/event&#39;，然后对其进行base64编码，得：U0VMRUNUICogRlJPTSAncGlkL2RuYW1lL2V2ZW50Jw==</p>
 * @method void setSql(string $Sql) 设置<p>规则的SQL语句，如： SELECT * FROM &#39;pid/dname/event&#39;，然后对其进行base64编码，得：U0VMRUNUICogRlJPTSAncGlkL2RuYW1lL2V2ZW50Jw==</p>
 * @method string getDescription() 获取<p>规则描述。</p>
 * @method void setDescription(string $Description) 设置<p>规则描述。</p>
 * @method string getActions() 获取<p>行为的JSON字符串。</p>
 * @method void setActions(string $Actions) 设置<p>行为的JSON字符串。</p>
 * @method boolean getRuleDisabled() 获取<p>是否禁用规则</p>
 * @method void setRuleDisabled(boolean $RuleDisabled) 设置<p>是否禁用规则</p>
 * @method string getInstanceId() 获取<p>实例id</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例id</p>
 */
class TopicRule extends AbstractModel
{
    /**
     * @var string <p>规则名称。</p>
     */
    public $RuleName;

    /**
     * @var string <p>规则的SQL语句，如： SELECT * FROM &#39;pid/dname/event&#39;，然后对其进行base64编码，得：U0VMRUNUICogRlJPTSAncGlkL2RuYW1lL2V2ZW50Jw==</p>
     */
    public $Sql;

    /**
     * @var string <p>规则描述。</p>
     */
    public $Description;

    /**
     * @var string <p>行为的JSON字符串。</p>
     */
    public $Actions;

    /**
     * @var boolean <p>是否禁用规则</p>
     */
    public $RuleDisabled;

    /**
     * @var string <p>实例id</p>
     */
    public $InstanceId;

    /**
     * @param string $RuleName <p>规则名称。</p>
     * @param string $Sql <p>规则的SQL语句，如： SELECT * FROM &#39;pid/dname/event&#39;，然后对其进行base64编码，得：U0VMRUNUICogRlJPTSAncGlkL2RuYW1lL2V2ZW50Jw==</p>
     * @param string $Description <p>规则描述。</p>
     * @param string $Actions <p>行为的JSON字符串。</p>
     * @param boolean $RuleDisabled <p>是否禁用规则</p>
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

        if (array_key_exists("Sql",$param) and $param["Sql"] !== null) {
            $this->Sql = $param["Sql"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Actions",$param) and $param["Actions"] !== null) {
            $this->Actions = $param["Actions"];
        }

        if (array_key_exists("RuleDisabled",$param) and $param["RuleDisabled"] !== null) {
            $this->RuleDisabled = $param["RuleDisabled"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }
    }
}
