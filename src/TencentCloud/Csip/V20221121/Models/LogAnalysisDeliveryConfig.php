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
 * 投递详情
 *
 * @method string getProduct() 获取<p>产品名</p>
 * @method void setProduct(string $Product) 设置<p>产品名</p>
 * @method string getLogCategory() 获取<p>日志分类</p>
 * @method void setLogCategory(string $LogCategory) 设置<p>日志分类</p>
 * @method integer getSwitch() 获取<p>投递开关 1:开启 0:关闭</p>
 * @method void setSwitch(integer $Switch) 设置<p>投递开关 1:开启 0:关闭</p>
 * @method string getTopicName() 获取<p>topic名称</p>
 * @method void setTopicName(string $TopicName) 设置<p>topic名称</p>
 * @method string getInstanceId() 获取<p>实例ID</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例ID</p>
 * @method array getLogSubCategory() 获取<p>日志子分类</p>
 * @method void setLogSubCategory(array $LogSubCategory) 设置<p>日志子分类</p>
 * @method integer getIsAllSubCategory() 获取<p>是否全部分类</p>
 * @method void setIsAllSubCategory(integer $IsAllSubCategory) 设置<p>是否全部分类</p>
 * @method string getTopicId() 获取<p>日志主题 ID</p>
 * @method void setTopicId(string $TopicId) 设置<p>日志主题 ID</p>
 * @method string getRegion() 获取<p>地域</p>
 * @method void setRegion(string $Region) 设置<p>地域</p>
 * @method string getLogsetName() 获取<p>日志名称</p>
 * @method void setLogsetName(string $LogsetName) 设置<p>日志名称</p>
 * @method string getLogsetId() 获取<p>日志集ID</p>
 * @method void setLogsetId(string $LogsetId) 设置<p>日志集ID</p>
 * @method array getUin() 获取<p>来源账号 Uin 列表</p>
 * @method void setUin(array $Uin) 设置<p>来源账号 Uin 列表</p>
 * @method array getMemberId() 获取<p>投递配置对应的memberIDs</p>
 * @method void setMemberId(array $MemberId) 设置<p>投递配置对应的memberIDs</p>
 * @method integer getDeliveryStatus() 获取<p>投递状态:1:正常 2:存在错误 3:失败</p>
 * @method void setDeliveryStatus(integer $DeliveryStatus) 设置<p>投递状态:1:正常 2:存在错误 3:失败</p>
 * @method string getErrorInfo() 获取<p>错误信息</p>
 * @method void setErrorInfo(string $ErrorInfo) 设置<p>错误信息</p>
 * @method string getUpdateTime() 获取<p>最近更新时间（只读字段）</p>
 * @method void setUpdateTime(string $UpdateTime) 设置<p>最近更新时间（只读字段）</p>
 * @method array getAppId() 获取<p>来源账号 AppId 列表</p>
 * @method void setAppId(array $AppId) 设置<p>来源账号 AppId 列表</p>
 */
class LogAnalysisDeliveryConfig extends AbstractModel
{
    /**
     * @var string <p>产品名</p>
     */
    public $Product;

    /**
     * @var string <p>日志分类</p>
     */
    public $LogCategory;

    /**
     * @var integer <p>投递开关 1:开启 0:关闭</p>
     */
    public $Switch;

    /**
     * @var string <p>topic名称</p>
     */
    public $TopicName;

    /**
     * @var string <p>实例ID</p>
     */
    public $InstanceId;

    /**
     * @var array <p>日志子分类</p>
     */
    public $LogSubCategory;

    /**
     * @var integer <p>是否全部分类</p>
     */
    public $IsAllSubCategory;

    /**
     * @var string <p>日志主题 ID</p>
     */
    public $TopicId;

    /**
     * @var string <p>地域</p>
     */
    public $Region;

    /**
     * @var string <p>日志名称</p>
     */
    public $LogsetName;

    /**
     * @var string <p>日志集ID</p>
     */
    public $LogsetId;

    /**
     * @var array <p>来源账号 Uin 列表</p>
     */
    public $Uin;

    /**
     * @var array <p>投递配置对应的memberIDs</p>
     */
    public $MemberId;

    /**
     * @var integer <p>投递状态:1:正常 2:存在错误 3:失败</p>
     */
    public $DeliveryStatus;

    /**
     * @var string <p>错误信息</p>
     */
    public $ErrorInfo;

    /**
     * @var string <p>最近更新时间（只读字段）</p>
     */
    public $UpdateTime;

    /**
     * @var array <p>来源账号 AppId 列表</p>
     */
    public $AppId;

    /**
     * @param string $Product <p>产品名</p>
     * @param string $LogCategory <p>日志分类</p>
     * @param integer $Switch <p>投递开关 1:开启 0:关闭</p>
     * @param string $TopicName <p>topic名称</p>
     * @param string $InstanceId <p>实例ID</p>
     * @param array $LogSubCategory <p>日志子分类</p>
     * @param integer $IsAllSubCategory <p>是否全部分类</p>
     * @param string $TopicId <p>日志主题 ID</p>
     * @param string $Region <p>地域</p>
     * @param string $LogsetName <p>日志名称</p>
     * @param string $LogsetId <p>日志集ID</p>
     * @param array $Uin <p>来源账号 Uin 列表</p>
     * @param array $MemberId <p>投递配置对应的memberIDs</p>
     * @param integer $DeliveryStatus <p>投递状态:1:正常 2:存在错误 3:失败</p>
     * @param string $ErrorInfo <p>错误信息</p>
     * @param string $UpdateTime <p>最近更新时间（只读字段）</p>
     * @param array $AppId <p>来源账号 AppId 列表</p>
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
        if (array_key_exists("Product",$param) and $param["Product"] !== null) {
            $this->Product = $param["Product"];
        }

        if (array_key_exists("LogCategory",$param) and $param["LogCategory"] !== null) {
            $this->LogCategory = $param["LogCategory"];
        }

        if (array_key_exists("Switch",$param) and $param["Switch"] !== null) {
            $this->Switch = $param["Switch"];
        }

        if (array_key_exists("TopicName",$param) and $param["TopicName"] !== null) {
            $this->TopicName = $param["TopicName"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("LogSubCategory",$param) and $param["LogSubCategory"] !== null) {
            $this->LogSubCategory = $param["LogSubCategory"];
        }

        if (array_key_exists("IsAllSubCategory",$param) and $param["IsAllSubCategory"] !== null) {
            $this->IsAllSubCategory = $param["IsAllSubCategory"];
        }

        if (array_key_exists("TopicId",$param) and $param["TopicId"] !== null) {
            $this->TopicId = $param["TopicId"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("LogsetName",$param) and $param["LogsetName"] !== null) {
            $this->LogsetName = $param["LogsetName"];
        }

        if (array_key_exists("LogsetId",$param) and $param["LogsetId"] !== null) {
            $this->LogsetId = $param["LogsetId"];
        }

        if (array_key_exists("Uin",$param) and $param["Uin"] !== null) {
            $this->Uin = $param["Uin"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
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

        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }
    }
}
