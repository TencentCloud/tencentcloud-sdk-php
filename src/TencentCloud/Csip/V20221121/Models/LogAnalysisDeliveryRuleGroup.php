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
 * 单个投递规则组：一批日志子类型投递到一个目标。规则组没有ID，数组下标即编号
 *
 * @method array getLogSubCategory() 获取<p>该组投递的日志子分类</p>
 * @method void setLogSubCategory(array $LogSubCategory) 设置<p>该组投递的日志子分类</p>
 * @method integer getIsAllSubCategory() 获取<p>是否投递该分类下全部子分类 0否 1是</p>
 * @method void setIsAllSubCategory(integer $IsAllSubCategory) 设置<p>是否投递该分类下全部子分类 0否 1是</p>
 * @method string getRegion() 获取<p>目标地域</p>
 * @method void setRegion(string $Region) 设置<p>目标地域</p>
 * @method string getLogsetId() 获取<p>日志集ID</p>
 * @method void setLogsetId(string $LogsetId) 设置<p>日志集ID</p>
 * @method string getLogsetName() 获取<p>日志集名称</p>
 * @method void setLogsetName(string $LogsetName) 设置<p>日志集名称</p>
 * @method string getTopicId() 获取<p>Kafka TopicId / CLS TopicId</p>
 * @method void setTopicId(string $TopicId) 设置<p>Kafka TopicId / CLS TopicId</p>
 * @method string getTopicName() 获取<p>Kafka TopicName</p>
 * @method void setTopicName(string $TopicName) 设置<p>Kafka TopicName</p>
 * @method string getInstanceId() 获取<p>CLS投递任务ID，只读字段，写入时忽略</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>CLS投递任务ID，只读字段，写入时忽略</p>
 * @method integer getDeliveryStatus() 获取<p>本规则组的投递状态，只读字段，写入时忽略</p>
 * @method void setDeliveryStatus(integer $DeliveryStatus) 设置<p>本规则组的投递状态，只读字段，写入时忽略</p>
 * @method string getErrorInfo() 获取<p>本规则组的错误信息，只读字段，写入时忽略</p>
 * @method void setErrorInfo(string $ErrorInfo) 设置<p>本规则组的错误信息，只读字段，写入时忽略</p>
 * @method string getUpdateTime() 获取<p>最近更新时间，只读字段，写入时忽略</p>
 * @method void setUpdateTime(string $UpdateTime) 设置<p>最近更新时间，只读字段，写入时忽略</p>
 */
class LogAnalysisDeliveryRuleGroup extends AbstractModel
{
    /**
     * @var array <p>该组投递的日志子分类</p>
     */
    public $LogSubCategory;

    /**
     * @var integer <p>是否投递该分类下全部子分类 0否 1是</p>
     */
    public $IsAllSubCategory;

    /**
     * @var string <p>目标地域</p>
     */
    public $Region;

    /**
     * @var string <p>日志集ID</p>
     */
    public $LogsetId;

    /**
     * @var string <p>日志集名称</p>
     */
    public $LogsetName;

    /**
     * @var string <p>Kafka TopicId / CLS TopicId</p>
     */
    public $TopicId;

    /**
     * @var string <p>Kafka TopicName</p>
     */
    public $TopicName;

    /**
     * @var string <p>CLS投递任务ID，只读字段，写入时忽略</p>
     */
    public $InstanceId;

    /**
     * @var integer <p>本规则组的投递状态，只读字段，写入时忽略</p>
     */
    public $DeliveryStatus;

    /**
     * @var string <p>本规则组的错误信息，只读字段，写入时忽略</p>
     */
    public $ErrorInfo;

    /**
     * @var string <p>最近更新时间，只读字段，写入时忽略</p>
     */
    public $UpdateTime;

    /**
     * @param array $LogSubCategory <p>该组投递的日志子分类</p>
     * @param integer $IsAllSubCategory <p>是否投递该分类下全部子分类 0否 1是</p>
     * @param string $Region <p>目标地域</p>
     * @param string $LogsetId <p>日志集ID</p>
     * @param string $LogsetName <p>日志集名称</p>
     * @param string $TopicId <p>Kafka TopicId / CLS TopicId</p>
     * @param string $TopicName <p>Kafka TopicName</p>
     * @param string $InstanceId <p>CLS投递任务ID，只读字段，写入时忽略</p>
     * @param integer $DeliveryStatus <p>本规则组的投递状态，只读字段，写入时忽略</p>
     * @param string $ErrorInfo <p>本规则组的错误信息，只读字段，写入时忽略</p>
     * @param string $UpdateTime <p>最近更新时间，只读字段，写入时忽略</p>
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
        if (array_key_exists("LogSubCategory",$param) and $param["LogSubCategory"] !== null) {
            $this->LogSubCategory = $param["LogSubCategory"];
        }

        if (array_key_exists("IsAllSubCategory",$param) and $param["IsAllSubCategory"] !== null) {
            $this->IsAllSubCategory = $param["IsAllSubCategory"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("LogsetId",$param) and $param["LogsetId"] !== null) {
            $this->LogsetId = $param["LogsetId"];
        }

        if (array_key_exists("LogsetName",$param) and $param["LogsetName"] !== null) {
            $this->LogsetName = $param["LogsetName"];
        }

        if (array_key_exists("TopicId",$param) and $param["TopicId"] !== null) {
            $this->TopicId = $param["TopicId"];
        }

        if (array_key_exists("TopicName",$param) and $param["TopicName"] !== null) {
            $this->TopicName = $param["TopicName"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("DeliveryStatus",$param) and $param["DeliveryStatus"] !== null) {
            $this->DeliveryStatus = $param["DeliveryStatus"];
        }

        if (array_key_exists("ErrorInfo",$param) and $param["ErrorInfo"] !== null) {
            $this->ErrorInfo = $param["ErrorInfo"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }
    }
}
