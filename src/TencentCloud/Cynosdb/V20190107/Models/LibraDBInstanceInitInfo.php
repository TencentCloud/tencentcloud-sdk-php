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
 * libra实例初始化信息
 *
 * @method integer getCpu() 获取<p>cpu</p>
 * @method void setCpu(integer $Cpu) 设置<p>cpu</p>
 * @method integer getMemory() 获取<p>内存</p>
 * @method void setMemory(integer $Memory) 设置<p>内存</p>
 * @method integer getStorageSize() 获取<p>硬盘</p>
 * @method void setStorageSize(integer $StorageSize) 设置<p>硬盘</p>
 * @method string getStorageType() 获取<p>存储类型</p>
 * @method void setStorageType(string $StorageType) 设置<p>存储类型</p>
 * @method string getInstanceType() 获取<p>实例类型</p>
 * @method void setInstanceType(string $InstanceType) 设置<p>实例类型</p>
 * @method string getLibraDBVersion() 获取<p>实例版本</p>
 * @method void setLibraDBVersion(string $LibraDBVersion) 设置<p>实例版本</p>
 * @method integer getInstanceCount() 获取<p>实例数量</p>
 * @method void setInstanceCount(integer $InstanceCount) 设置<p>实例数量</p>
 * @method string getVpcId() 获取<p>vpc id</p>
 * @method void setVpcId(string $VpcId) 设置<p>vpc id</p>
 * @method string getSubnetId() 获取<p>subnet id</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>subnet id</p>
 * @method integer getPort() 获取<p>端口</p>
 * @method void setPort(integer $Port) 设置<p>端口</p>
 * @method integer getReplicasNum() 获取<p>购买实例副本数</p>
 * @method void setReplicasNum(integer $ReplicasNum) 设置<p>购买实例副本数</p>
 */
class LibraDBInstanceInitInfo extends AbstractModel
{
    /**
     * @var integer <p>cpu</p>
     */
    public $Cpu;

    /**
     * @var integer <p>内存</p>
     */
    public $Memory;

    /**
     * @var integer <p>硬盘</p>
     */
    public $StorageSize;

    /**
     * @var string <p>存储类型</p>
     */
    public $StorageType;

    /**
     * @var string <p>实例类型</p>
     */
    public $InstanceType;

    /**
     * @var string <p>实例版本</p>
     */
    public $LibraDBVersion;

    /**
     * @var integer <p>实例数量</p>
     */
    public $InstanceCount;

    /**
     * @var string <p>vpc id</p>
     */
    public $VpcId;

    /**
     * @var string <p>subnet id</p>
     */
    public $SubnetId;

    /**
     * @var integer <p>端口</p>
     */
    public $Port;

    /**
     * @var integer <p>购买实例副本数</p>
     */
    public $ReplicasNum;

    /**
     * @param integer $Cpu <p>cpu</p>
     * @param integer $Memory <p>内存</p>
     * @param integer $StorageSize <p>硬盘</p>
     * @param string $StorageType <p>存储类型</p>
     * @param string $InstanceType <p>实例类型</p>
     * @param string $LibraDBVersion <p>实例版本</p>
     * @param integer $InstanceCount <p>实例数量</p>
     * @param string $VpcId <p>vpc id</p>
     * @param string $SubnetId <p>subnet id</p>
     * @param integer $Port <p>端口</p>
     * @param integer $ReplicasNum <p>购买实例副本数</p>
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
        if (array_key_exists("Cpu",$param) and $param["Cpu"] !== null) {
            $this->Cpu = $param["Cpu"];
        }

        if (array_key_exists("Memory",$param) and $param["Memory"] !== null) {
            $this->Memory = $param["Memory"];
        }

        if (array_key_exists("StorageSize",$param) and $param["StorageSize"] !== null) {
            $this->StorageSize = $param["StorageSize"];
        }

        if (array_key_exists("StorageType",$param) and $param["StorageType"] !== null) {
            $this->StorageType = $param["StorageType"];
        }

        if (array_key_exists("InstanceType",$param) and $param["InstanceType"] !== null) {
            $this->InstanceType = $param["InstanceType"];
        }

        if (array_key_exists("LibraDBVersion",$param) and $param["LibraDBVersion"] !== null) {
            $this->LibraDBVersion = $param["LibraDBVersion"];
        }

        if (array_key_exists("InstanceCount",$param) and $param["InstanceCount"] !== null) {
            $this->InstanceCount = $param["InstanceCount"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }

        if (array_key_exists("ReplicasNum",$param) and $param["ReplicasNum"] !== null) {
            $this->ReplicasNum = $param["ReplicasNum"];
        }
    }
}
