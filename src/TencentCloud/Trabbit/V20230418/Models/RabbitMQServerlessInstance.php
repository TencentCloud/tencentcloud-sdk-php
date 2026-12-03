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
namespace TencentCloud\Trabbit\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * rabbitmq serverless 实例
 *
 * @method string getInstanceId() 获取<p>实例Id</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例Id</p>
 * @method string getInstanceName() 获取<p>实例名称</p>
 * @method void setInstanceName(string $InstanceName) 设置<p>实例名称</p>
 * @method string getInstanceVersion() 获取<p>实例版本号</p>
 * @method void setInstanceVersion(string $InstanceVersion) 设置<p>实例版本号</p>
 * @method integer getStatus() 获取<p>实例状态，0表示创建中，1表示正常，2表示隔离中，3表示已销毁，4 - 异常, 5 - 发货失败</p>
 * @method void setStatus(integer $Status) 设置<p>实例状态，0表示创建中，1表示正常，2表示隔离中，3表示已销毁，4 - 异常, 5 - 发货失败</p>
 * @method integer getMaxTps() 获取<p>TPS</p>
 * @method void setMaxTps(integer $MaxTps) 设置<p>TPS</p>
 * @method integer getMaxBandWidth() 获取<p>带宽</p>
 * @method void setMaxBandWidth(integer $MaxBandWidth) 设置<p>带宽</p>
 * @method integer getExpireTime() 获取<p>集群过期时间</p>
 * @method void setExpireTime(integer $ExpireTime) 设置<p>集群过期时间</p>
 * @method integer getAutoRenewFlag() 获取<p>自动续费标记，0表示默认状态(用户未设置，即初始状态即手动续费)， 1表示自动续费，2表示明确不自动续费(用户设置)</p>
 * @method void setAutoRenewFlag(integer $AutoRenewFlag) 设置<p>自动续费标记，0表示默认状态(用户未设置，即初始状态即手动续费)， 1表示自动续费，2表示明确不自动续费(用户设置)</p>
 * @method integer getPayMode() 获取<p>0-后付费，1-预付费</p>
 * @method void setPayMode(integer $PayMode) 设置<p>0-后付费，1-预付费</p>
 * @method string getRemark() 获取<p>备注</p>
 * @method void setRemark(string $Remark) 设置<p>备注</p>
 * @method string getSpecName() 获取<p>集群规格</p>
 * @method void setSpecName(string $SpecName) 设置<p>集群规格</p>
 * @method string getExceptionInformation() 获取<p>异常信息</p>
 * @method void setExceptionInformation(string $ExceptionInformation) 设置<p>异常信息</p>
 * @method string getPublicAccessEndpoint() 获取<p>公网接入点</p>
 * @method void setPublicAccessEndpoint(string $PublicAccessEndpoint) 设置<p>公网接入点</p>
 * @method array getVpcs() 获取<p>私有网络接入点</p>
 * @method void setVpcs(array $Vpcs) 设置<p>私有网络接入点</p>
 * @method integer getClusterStatus() 获取<p>实例状态，0表示创建中，1表示正常，2表示隔离中，3表示已销毁，4 - 异常, 5 - 发货失败</p>
 * @method void setClusterStatus(integer $ClusterStatus) 设置<p>实例状态，0表示创建中，1表示正常，2表示隔离中，3表示已销毁，4 - 异常, 5 - 发货失败</p>
 * @method integer getInstanceType() 获取<p>集群类型：1</p>
 * @method void setInstanceType(integer $InstanceType) 设置<p>集群类型：1</p>
 * @method integer getCreateTime() 获取<p>过期时间</p>
 * @method void setCreateTime(integer $CreateTime) 设置<p>过期时间</p>
 * @method integer getNodeCount() 获取<p>为了兼容托管版，固定值 0</p>
 * @method void setNodeCount(integer $NodeCount) 设置<p>为了兼容托管版，固定值 0</p>
 * @method integer getMaxStorage() 获取<p>为了兼容托管版，固定值 0</p>
 * @method void setMaxStorage(integer $MaxStorage) 设置<p>为了兼容托管版，固定值 0</p>
 * @method integer getIsolatedTime() 获取<p>隔离时间</p>
 * @method void setIsolatedTime(integer $IsolatedTime) 设置<p>隔离时间</p>
 * @method string getServerlessExt() 获取<p>Serverless 扩展字段</p>
 * @method void setServerlessExt(string $ServerlessExt) 设置<p>Serverless 扩展字段</p>
 * @method array getTags() 获取<p>实例标签列表</p>
 * @method void setTags(array $Tags) 设置<p>实例标签列表</p>
 * @method string getTlsPublicAccessEndpoint() 获取<p>公网TLS接入点</p>
 * @method void setTlsPublicAccessEndpoint(string $TlsPublicAccessEndpoint) 设置<p>公网TLS接入点</p>
 */
class RabbitMQServerlessInstance extends AbstractModel
{
    /**
     * @var string <p>实例Id</p>
     */
    public $InstanceId;

    /**
     * @var string <p>实例名称</p>
     */
    public $InstanceName;

    /**
     * @var string <p>实例版本号</p>
     */
    public $InstanceVersion;

    /**
     * @var integer <p>实例状态，0表示创建中，1表示正常，2表示隔离中，3表示已销毁，4 - 异常, 5 - 发货失败</p>
     */
    public $Status;

    /**
     * @var integer <p>TPS</p>
     */
    public $MaxTps;

    /**
     * @var integer <p>带宽</p>
     */
    public $MaxBandWidth;

    /**
     * @var integer <p>集群过期时间</p>
     */
    public $ExpireTime;

    /**
     * @var integer <p>自动续费标记，0表示默认状态(用户未设置，即初始状态即手动续费)， 1表示自动续费，2表示明确不自动续费(用户设置)</p>
     */
    public $AutoRenewFlag;

    /**
     * @var integer <p>0-后付费，1-预付费</p>
     */
    public $PayMode;

    /**
     * @var string <p>备注</p>
     */
    public $Remark;

    /**
     * @var string <p>集群规格</p>
     */
    public $SpecName;

    /**
     * @var string <p>异常信息</p>
     */
    public $ExceptionInformation;

    /**
     * @var string <p>公网接入点</p>
     */
    public $PublicAccessEndpoint;

    /**
     * @var array <p>私有网络接入点</p>
     */
    public $Vpcs;

    /**
     * @var integer <p>实例状态，0表示创建中，1表示正常，2表示隔离中，3表示已销毁，4 - 异常, 5 - 发货失败</p>
     */
    public $ClusterStatus;

    /**
     * @var integer <p>集群类型：1</p>
     */
    public $InstanceType;

    /**
     * @var integer <p>过期时间</p>
     */
    public $CreateTime;

    /**
     * @var integer <p>为了兼容托管版，固定值 0</p>
     */
    public $NodeCount;

    /**
     * @var integer <p>为了兼容托管版，固定值 0</p>
     */
    public $MaxStorage;

    /**
     * @var integer <p>隔离时间</p>
     */
    public $IsolatedTime;

    /**
     * @var string <p>Serverless 扩展字段</p>
     */
    public $ServerlessExt;

    /**
     * @var array <p>实例标签列表</p>
     */
    public $Tags;

    /**
     * @var string <p>公网TLS接入点</p>
     */
    public $TlsPublicAccessEndpoint;

    /**
     * @param string $InstanceId <p>实例Id</p>
     * @param string $InstanceName <p>实例名称</p>
     * @param string $InstanceVersion <p>实例版本号</p>
     * @param integer $Status <p>实例状态，0表示创建中，1表示正常，2表示隔离中，3表示已销毁，4 - 异常, 5 - 发货失败</p>
     * @param integer $MaxTps <p>TPS</p>
     * @param integer $MaxBandWidth <p>带宽</p>
     * @param integer $ExpireTime <p>集群过期时间</p>
     * @param integer $AutoRenewFlag <p>自动续费标记，0表示默认状态(用户未设置，即初始状态即手动续费)， 1表示自动续费，2表示明确不自动续费(用户设置)</p>
     * @param integer $PayMode <p>0-后付费，1-预付费</p>
     * @param string $Remark <p>备注</p>
     * @param string $SpecName <p>集群规格</p>
     * @param string $ExceptionInformation <p>异常信息</p>
     * @param string $PublicAccessEndpoint <p>公网接入点</p>
     * @param array $Vpcs <p>私有网络接入点</p>
     * @param integer $ClusterStatus <p>实例状态，0表示创建中，1表示正常，2表示隔离中，3表示已销毁，4 - 异常, 5 - 发货失败</p>
     * @param integer $InstanceType <p>集群类型：1</p>
     * @param integer $CreateTime <p>过期时间</p>
     * @param integer $NodeCount <p>为了兼容托管版，固定值 0</p>
     * @param integer $MaxStorage <p>为了兼容托管版，固定值 0</p>
     * @param integer $IsolatedTime <p>隔离时间</p>
     * @param string $ServerlessExt <p>Serverless 扩展字段</p>
     * @param array $Tags <p>实例标签列表</p>
     * @param string $TlsPublicAccessEndpoint <p>公网TLS接入点</p>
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }

        if (array_key_exists("InstanceVersion",$param) and $param["InstanceVersion"] !== null) {
            $this->InstanceVersion = $param["InstanceVersion"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("MaxTps",$param) and $param["MaxTps"] !== null) {
            $this->MaxTps = $param["MaxTps"];
        }

        if (array_key_exists("MaxBandWidth",$param) and $param["MaxBandWidth"] !== null) {
            $this->MaxBandWidth = $param["MaxBandWidth"];
        }

        if (array_key_exists("ExpireTime",$param) and $param["ExpireTime"] !== null) {
            $this->ExpireTime = $param["ExpireTime"];
        }

        if (array_key_exists("AutoRenewFlag",$param) and $param["AutoRenewFlag"] !== null) {
            $this->AutoRenewFlag = $param["AutoRenewFlag"];
        }

        if (array_key_exists("PayMode",$param) and $param["PayMode"] !== null) {
            $this->PayMode = $param["PayMode"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("SpecName",$param) and $param["SpecName"] !== null) {
            $this->SpecName = $param["SpecName"];
        }

        if (array_key_exists("ExceptionInformation",$param) and $param["ExceptionInformation"] !== null) {
            $this->ExceptionInformation = $param["ExceptionInformation"];
        }

        if (array_key_exists("PublicAccessEndpoint",$param) and $param["PublicAccessEndpoint"] !== null) {
            $this->PublicAccessEndpoint = $param["PublicAccessEndpoint"];
        }

        if (array_key_exists("Vpcs",$param) and $param["Vpcs"] !== null) {
            $this->Vpcs = [];
            foreach ($param["Vpcs"] as $key => $value){
                $obj = new RabbitMQServerlessEndpoint();
                $obj->deserialize($value);
                array_push($this->Vpcs, $obj);
            }
        }

        if (array_key_exists("ClusterStatus",$param) and $param["ClusterStatus"] !== null) {
            $this->ClusterStatus = $param["ClusterStatus"];
        }

        if (array_key_exists("InstanceType",$param) and $param["InstanceType"] !== null) {
            $this->InstanceType = $param["InstanceType"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("NodeCount",$param) and $param["NodeCount"] !== null) {
            $this->NodeCount = $param["NodeCount"];
        }

        if (array_key_exists("MaxStorage",$param) and $param["MaxStorage"] !== null) {
            $this->MaxStorage = $param["MaxStorage"];
        }

        if (array_key_exists("IsolatedTime",$param) and $param["IsolatedTime"] !== null) {
            $this->IsolatedTime = $param["IsolatedTime"];
        }

        if (array_key_exists("ServerlessExt",$param) and $param["ServerlessExt"] !== null) {
            $this->ServerlessExt = $param["ServerlessExt"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new RabbitMQServerlessTag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("TlsPublicAccessEndpoint",$param) and $param["TlsPublicAccessEndpoint"] !== null) {
            $this->TlsPublicAccessEndpoint = $param["TlsPublicAccessEndpoint"];
        }
    }
}
