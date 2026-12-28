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
 * 镜像关联超级节点
 *
 * @method string getInstanceId() 获取<p>实例Id</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例Id</p>
 * @method string getInstanceName() 获取<p>实例名</p>
 * @method void setInstanceName(string $InstanceName) 设置<p>实例名</p>
 * @method string getOwnerAccountName() 获取<p>pod所属账号名</p>
 * @method void setOwnerAccountName(string $OwnerAccountName) 设置<p>pod所属账号名</p>
 * @method integer getOwnerAppId() 获取<p>pod所属账号appid</p>
 * @method void setOwnerAppId(integer $OwnerAppId) 设置<p>pod所属账号appid</p>
 * @method string getOwnerUin() 获取<p>pod所属账号uin</p>
 * @method void setOwnerUin(string $OwnerUin) 设置<p>pod所属账号uin</p>
 * @method string getClientStatus() 获取<p>客户端状态</p>
 * @method void setClientStatus(string $ClientStatus) 设置<p>客户端状态</p>
 * @method string getNodeId() 获取<p>节点Id</p>
 * @method void setNodeId(string $NodeId) 设置<p>节点Id</p>
 * @method string getNodeName() 获取<p>节点名</p>
 * @method void setNodeName(string $NodeName) 设置<p>节点名</p>
 * @method string getRunStatus() 获取<p>节点状态</p>
 * @method void setRunStatus(string $RunStatus) 设置<p>节点状态</p>
 * @method string getClusterId() 获取<p>集群id</p>
 * @method void setClusterId(string $ClusterId) 设置<p>集群id</p>
 * @method string getClusterCaMd5() 获取<p>集群唯一Id</p>
 * @method void setClusterCaMd5(string $ClusterCaMd5) 设置<p>集群唯一Id</p>
 * @method string getUniqueID() 获取<p>节点唯一Id</p>
 * @method void setUniqueID(string $UniqueID) 设置<p>节点唯一Id</p>
 * @method string getCidrBlock() 获取<p>节点所在网段</p>
 * @method void setCidrBlock(string $CidrBlock) 设置<p>节点所在网段</p>
 */
class ImageAssociatedSuperNode extends AbstractModel
{
    /**
     * @var string <p>实例Id</p>
     */
    public $InstanceId;

    /**
     * @var string <p>实例名</p>
     */
    public $InstanceName;

    /**
     * @var string <p>pod所属账号名</p>
     */
    public $OwnerAccountName;

    /**
     * @var integer <p>pod所属账号appid</p>
     */
    public $OwnerAppId;

    /**
     * @var string <p>pod所属账号uin</p>
     */
    public $OwnerUin;

    /**
     * @var string <p>客户端状态</p>
     */
    public $ClientStatus;

    /**
     * @var string <p>节点Id</p>
     */
    public $NodeId;

    /**
     * @var string <p>节点名</p>
     */
    public $NodeName;

    /**
     * @var string <p>节点状态</p>
     */
    public $RunStatus;

    /**
     * @var string <p>集群id</p>
     */
    public $ClusterId;

    /**
     * @var string <p>集群唯一Id</p>
     */
    public $ClusterCaMd5;

    /**
     * @var string <p>节点唯一Id</p>
     */
    public $UniqueID;

    /**
     * @var string <p>节点所在网段</p>
     */
    public $CidrBlock;

    /**
     * @param string $InstanceId <p>实例Id</p>
     * @param string $InstanceName <p>实例名</p>
     * @param string $OwnerAccountName <p>pod所属账号名</p>
     * @param integer $OwnerAppId <p>pod所属账号appid</p>
     * @param string $OwnerUin <p>pod所属账号uin</p>
     * @param string $ClientStatus <p>客户端状态</p>
     * @param string $NodeId <p>节点Id</p>
     * @param string $NodeName <p>节点名</p>
     * @param string $RunStatus <p>节点状态</p>
     * @param string $ClusterId <p>集群id</p>
     * @param string $ClusterCaMd5 <p>集群唯一Id</p>
     * @param string $UniqueID <p>节点唯一Id</p>
     * @param string $CidrBlock <p>节点所在网段</p>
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

        if (array_key_exists("OwnerAccountName",$param) and $param["OwnerAccountName"] !== null) {
            $this->OwnerAccountName = $param["OwnerAccountName"];
        }

        if (array_key_exists("OwnerAppId",$param) and $param["OwnerAppId"] !== null) {
            $this->OwnerAppId = $param["OwnerAppId"];
        }

        if (array_key_exists("OwnerUin",$param) and $param["OwnerUin"] !== null) {
            $this->OwnerUin = $param["OwnerUin"];
        }

        if (array_key_exists("ClientStatus",$param) and $param["ClientStatus"] !== null) {
            $this->ClientStatus = $param["ClientStatus"];
        }

        if (array_key_exists("NodeId",$param) and $param["NodeId"] !== null) {
            $this->NodeId = $param["NodeId"];
        }

        if (array_key_exists("NodeName",$param) and $param["NodeName"] !== null) {
            $this->NodeName = $param["NodeName"];
        }

        if (array_key_exists("RunStatus",$param) and $param["RunStatus"] !== null) {
            $this->RunStatus = $param["RunStatus"];
        }

        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("ClusterCaMd5",$param) and $param["ClusterCaMd5"] !== null) {
            $this->ClusterCaMd5 = $param["ClusterCaMd5"];
        }

        if (array_key_exists("UniqueID",$param) and $param["UniqueID"] !== null) {
            $this->UniqueID = $param["UniqueID"];
        }

        if (array_key_exists("CidrBlock",$param) and $param["CidrBlock"] !== null) {
            $this->CidrBlock = $param["CidrBlock"];
        }
    }
}
