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
namespace TencentCloud\Cynosdb\V20190107\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 审计规则模板的详情
 *
 * @method string getRuleTemplateId() 获取<p>规则模板ID。</p>
 * @method void setRuleTemplateId(string $RuleTemplateId) 设置<p>规则模板ID。</p>
 * @method string getRuleTemplateName() 获取<p>规则模板名称。</p>
 * @method void setRuleTemplateName(string $RuleTemplateName) 设置<p>规则模板名称。</p>
 * @method array getRuleFilters() 获取<p>规则模板的过滤条件</p>
 * @method void setRuleFilters(array $RuleFilters) 设置<p>规则模板的过滤条件</p>
 * @method string getDescription() 获取<p>规则模板描述。</p>
 * @method void setDescription(string $Description) 设置<p>规则模板描述。</p>
 * @method string getCreateAt() 获取<p>规则模板创建时间。</p>
 * @method void setCreateAt(string $CreateAt) 设置<p>规则模板创建时间。</p>
 * @method string getUpdateAt() 获取<p>规则模板修改时间。</p>
 * @method void setUpdateAt(string $UpdateAt) 设置<p>规则模板修改时间。</p>
 * @method integer getAlarmLevel() 获取<p>告警等级。1-低风险，2-中风险，3-高风险。</p>
 * @method void setAlarmLevel(integer $AlarmLevel) 设置<p>告警等级。1-低风险，2-中风险，3-高风险。</p>
 * @method integer getAlarmPolicy() 获取<p>告警策略。0-不告警，1-告警。</p>
 * @method void setAlarmPolicy(integer $AlarmPolicy) 设置<p>告警策略。0-不告警，1-告警。</p>
 * @method integer getStatus() 获取<p>模板状态。0-无任务 ，1-修改中。</p>
 * @method void setStatus(integer $Status) 设置<p>模板状态。0-无任务 ，1-修改中。</p>
 * @method array getAffectedInstances() 获取<p>规则模板应用在哪些实例。</p>
 * @method void setAffectedInstances(array $AffectedInstances) 设置<p>规则模板应用在哪些实例。</p>
 */
class AuditRuleTemplateInfo extends AbstractModel
{
    /**
     * @var string <p>规则模板ID。</p>
     */
    public $RuleTemplateId;

    /**
     * @var string <p>规则模板名称。</p>
     */
    public $RuleTemplateName;

    /**
     * @var array <p>规则模板的过滤条件</p>
     */
    public $RuleFilters;

    /**
     * @var string <p>规则模板描述。</p>
     */
    public $Description;

    /**
     * @var string <p>规则模板创建时间。</p>
     */
    public $CreateAt;

    /**
     * @var string <p>规则模板修改时间。</p>
     */
    public $UpdateAt;

    /**
     * @var integer <p>告警等级。1-低风险，2-中风险，3-高风险。</p>
     */
    public $AlarmLevel;

    /**
     * @var integer <p>告警策略。0-不告警，1-告警。</p>
     */
    public $AlarmPolicy;

    /**
     * @var integer <p>模板状态。0-无任务 ，1-修改中。</p>
     */
    public $Status;

    /**
     * @var array <p>规则模板应用在哪些实例。</p>
     */
    public $AffectedInstances;

    /**
     * @param string $RuleTemplateId <p>规则模板ID。</p>
     * @param string $RuleTemplateName <p>规则模板名称。</p>
     * @param array $RuleFilters <p>规则模板的过滤条件</p>
     * @param string $Description <p>规则模板描述。</p>
     * @param string $CreateAt <p>规则模板创建时间。</p>
     * @param string $UpdateAt <p>规则模板修改时间。</p>
     * @param integer $AlarmLevel <p>告警等级。1-低风险，2-中风险，3-高风险。</p>
     * @param integer $AlarmPolicy <p>告警策略。0-不告警，1-告警。</p>
     * @param integer $Status <p>模板状态。0-无任务 ，1-修改中。</p>
     * @param array $AffectedInstances <p>规则模板应用在哪些实例。</p>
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
        if (array_key_exists("RuleTemplateId",$param) and $param["RuleTemplateId"] !== null) {
            $this->RuleTemplateId = $param["RuleTemplateId"];
        }

        if (array_key_exists("RuleTemplateName",$param) and $param["RuleTemplateName"] !== null) {
            $this->RuleTemplateName = $param["RuleTemplateName"];
        }

        if (array_key_exists("RuleFilters",$param) and $param["RuleFilters"] !== null) {
            $this->RuleFilters = [];
            foreach ($param["RuleFilters"] as $key => $value){
                $obj = new RuleFilters();
                $obj->deserialize($value);
                array_push($this->RuleFilters, $obj);
            }
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("CreateAt",$param) and $param["CreateAt"] !== null) {
            $this->CreateAt = $param["CreateAt"];
        }

        if (array_key_exists("UpdateAt",$param) and $param["UpdateAt"] !== null) {
            $this->UpdateAt = $param["UpdateAt"];
        }

        if (array_key_exists("AlarmLevel",$param) and $param["AlarmLevel"] !== null) {
            $this->AlarmLevel = $param["AlarmLevel"];
        }

        if (array_key_exists("AlarmPolicy",$param) and $param["AlarmPolicy"] !== null) {
            $this->AlarmPolicy = $param["AlarmPolicy"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("AffectedInstances",$param) and $param["AffectedInstances"] !== null) {
            $this->AffectedInstances = $param["AffectedInstances"];
        }
    }
}
