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
namespace TencentCloud\Goosefs\V20220519\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 集群基本字段
 *
 * @method string getClusterId() 获取<p>集群ID</p>
 * @method void setClusterId(string $ClusterId) 设置<p>集群ID</p>
 * @method string getName() 获取<p>集群名</p>
 * @method void setName(string $Name) 设置<p>集群名</p>
 * @method string getZone() 获取<p>子网所在的可用区</p>
 * @method void setZone(string $Zone) 设置<p>子网所在的可用区</p>
 * @method string getType() 获取<p>集群类型, 可填goosefs</p>
 * @method void setType(string $Type) 设置<p>集群类型, 可填goosefs</p>
 * @method string getStatus() 获取<p>集群状态 ACTIVE(运行中), CREATING(创建中), DESTROYING(销毁中), FAIL(创建失败),Expanding(扩容中)</p>
 * @method void setStatus(string $Status) 设置<p>集群状态 ACTIVE(运行中), CREATING(创建中), DESTROYING(销毁中), FAIL(创建失败),Expanding(扩容中)</p>
 * @method string getVpcId() 获取<p>vpc ID</p>
 * @method void setVpcId(string $VpcId) 设置<p>vpc ID</p>
 * @method string getSubnetId() 获取<p>子网ID</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>子网ID</p>
 * @method string getCreateTime() 获取<p>创建时间</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>创建时间</p>
 * @method string getModifyTime() 获取<p>更新属性时间</p>
 * @method void setModifyTime(string $ModifyTime) 设置<p>更新属性时间</p>
 * @method array getTag() 获取<p>Tag数组</p>
 * @method void setTag(array $Tag) 设置<p>Tag数组</p>
 * @method string getSoftVersion() 获取<p>集群版本号</p>
 * @method void setSoftVersion(string $SoftVersion) 设置<p>集群版本号</p>
 * @method string getClusterDeployType() 获取<p>集群部署模式</p>
 * @method void setClusterDeployType(string $ClusterDeployType) 设置<p>集群部署模式</p>
 * @method integer getDataCapacity() 获取<p>集群容量，master 托管模式时=纳管 worker 容量</p>
 * @method void setDataCapacity(integer $DataCapacity) 设置<p>集群容量，master 托管模式时=纳管 worker 容量</p>
 * @method integer getMasterNodeCount() 获取<p>master 节点数量</p>
 * @method void setMasterNodeCount(integer $MasterNodeCount) 设置<p>master 节点数量</p>
 * @method integer getWorkerNodeCount() 获取<p>worker 节点数量</p>
 * @method void setWorkerNodeCount(integer $WorkerNodeCount) 设置<p>worker 节点数量</p>
 * @method integer getClientNodeCount() 获取<p>client 节点数</p>
 * @method void setClientNodeCount(integer $ClientNodeCount) 设置<p>client 节点数</p>
 * @method integer getOwnerUin() 获取<p>拥有者Uin</p>
 * @method void setOwnerUin(integer $OwnerUin) 设置<p>拥有者Uin</p>
 */
class ClusterInfo extends AbstractModel
{
    /**
     * @var string <p>集群ID</p>
     */
    public $ClusterId;

    /**
     * @var string <p>集群名</p>
     */
    public $Name;

    /**
     * @var string <p>子网所在的可用区</p>
     */
    public $Zone;

    /**
     * @var string <p>集群类型, 可填goosefs</p>
     */
    public $Type;

    /**
     * @var string <p>集群状态 ACTIVE(运行中), CREATING(创建中), DESTROYING(销毁中), FAIL(创建失败),Expanding(扩容中)</p>
     */
    public $Status;

    /**
     * @var string <p>vpc ID</p>
     */
    public $VpcId;

    /**
     * @var string <p>子网ID</p>
     */
    public $SubnetId;

    /**
     * @var string <p>创建时间</p>
     */
    public $CreateTime;

    /**
     * @var string <p>更新属性时间</p>
     */
    public $ModifyTime;

    /**
     * @var array <p>Tag数组</p>
     */
    public $Tag;

    /**
     * @var string <p>集群版本号</p>
     */
    public $SoftVersion;

    /**
     * @var string <p>集群部署模式</p>
     */
    public $ClusterDeployType;

    /**
     * @var integer <p>集群容量，master 托管模式时=纳管 worker 容量</p>
     */
    public $DataCapacity;

    /**
     * @var integer <p>master 节点数量</p>
     */
    public $MasterNodeCount;

    /**
     * @var integer <p>worker 节点数量</p>
     */
    public $WorkerNodeCount;

    /**
     * @var integer <p>client 节点数</p>
     */
    public $ClientNodeCount;

    /**
     * @var integer <p>拥有者Uin</p>
     */
    public $OwnerUin;

    /**
     * @param string $ClusterId <p>集群ID</p>
     * @param string $Name <p>集群名</p>
     * @param string $Zone <p>子网所在的可用区</p>
     * @param string $Type <p>集群类型, 可填goosefs</p>
     * @param string $Status <p>集群状态 ACTIVE(运行中), CREATING(创建中), DESTROYING(销毁中), FAIL(创建失败),Expanding(扩容中)</p>
     * @param string $VpcId <p>vpc ID</p>
     * @param string $SubnetId <p>子网ID</p>
     * @param string $CreateTime <p>创建时间</p>
     * @param string $ModifyTime <p>更新属性时间</p>
     * @param array $Tag <p>Tag数组</p>
     * @param string $SoftVersion <p>集群版本号</p>
     * @param string $ClusterDeployType <p>集群部署模式</p>
     * @param integer $DataCapacity <p>集群容量，master 托管模式时=纳管 worker 容量</p>
     * @param integer $MasterNodeCount <p>master 节点数量</p>
     * @param integer $WorkerNodeCount <p>worker 节点数量</p>
     * @param integer $ClientNodeCount <p>client 节点数</p>
     * @param integer $OwnerUin <p>拥有者Uin</p>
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
        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Zone",$param) and $param["Zone"] !== null) {
            $this->Zone = $param["Zone"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }

        if (array_key_exists("Tag",$param) and $param["Tag"] !== null) {
            $this->Tag = [];
            foreach ($param["Tag"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tag, $obj);
            }
        }

        if (array_key_exists("SoftVersion",$param) and $param["SoftVersion"] !== null) {
            $this->SoftVersion = $param["SoftVersion"];
        }

        if (array_key_exists("ClusterDeployType",$param) and $param["ClusterDeployType"] !== null) {
            $this->ClusterDeployType = $param["ClusterDeployType"];
        }

        if (array_key_exists("DataCapacity",$param) and $param["DataCapacity"] !== null) {
            $this->DataCapacity = $param["DataCapacity"];
        }

        if (array_key_exists("MasterNodeCount",$param) and $param["MasterNodeCount"] !== null) {
            $this->MasterNodeCount = $param["MasterNodeCount"];
        }

        if (array_key_exists("WorkerNodeCount",$param) and $param["WorkerNodeCount"] !== null) {
            $this->WorkerNodeCount = $param["WorkerNodeCount"];
        }

        if (array_key_exists("ClientNodeCount",$param) and $param["ClientNodeCount"] !== null) {
            $this->ClientNodeCount = $param["ClientNodeCount"];
        }

        if (array_key_exists("OwnerUin",$param) and $param["OwnerUin"] !== null) {
            $this->OwnerUin = $param["OwnerUin"];
        }
    }
}
