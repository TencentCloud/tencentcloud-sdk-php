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
 * 用户kafka配置
 *
 * @method string getKafkaName() 获取<p>实例名称 如 云镜测试环境</p>
 * @method void setKafkaName(string $KafkaName) 设置<p>实例名称 如 云镜测试环境</p>
 * @method string getKafkaId() 获取<p>实例ID 如 ckafka-ce80kte5</p>
 * @method void setKafkaId(string $KafkaId) 设置<p>实例ID 如 ckafka-ce80kte5</p>
 * @method integer getAccessMethod() 获取<p>接入方式，1公网域名接入，2支撑环境接入，3其他接入, 4 vpc接入</p>
 * @method void setAccessMethod(integer $AccessMethod) 设置<p>接入方式，1公网域名接入，2支撑环境接入，3其他接入, 4 vpc接入</p>
 * @method string getKafkaAddr() 获取<p>接入地址</p>
 * @method void setKafkaAddr(string $KafkaAddr) 设置<p>接入地址</p>
 * @method string getUserName() 获取<p>用户名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUserName(string $UserName) 设置<p>用户名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getHasPwd() 获取<p>0不用密码，1有密码</p>
 * @method void setHasPwd(integer $HasPwd) 设置<p>0不用密码，1有密码</p>
 * @method string getPassword() 获取<p>密码</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPassword(string $Password) 设置<p>密码</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getEnableSSL() 获取<p>是否启用SSL</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEnableSSL(integer $EnableSSL) 设置<p>是否启用SSL</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCkafkaUin() 获取<p>kafka uin</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCkafkaUin(string $CkafkaUin) 设置<p>kafka uin</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRegion() 获取<p>地域</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRegion(string $Region) 设置<p>地域</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getBandWidth() 获取<p>峰值带宽</p>
 * @method void setBandWidth(integer $BandWidth) 设置<p>峰值带宽</p>
 * @method integer getDiskSize() 获取<p>磁盘容量</p>
 * @method void setDiskSize(integer $DiskSize) 设置<p>磁盘容量</p>
 * @method string getKafkaVersion() 获取<p>kafka版本</p>
 * @method void setKafkaVersion(string $KafkaVersion) 设置<p>kafka版本</p>
 * @method string getVpcId() 获取<p>vpcid</p>
 * @method void setVpcId(string $VpcId) 设置<p>vpcid</p>
 * @method string getSubnetId() 获取<p>子网id</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>子网id</p>
 * @method integer getInstanceStatus() 获取<p>投递状态，1：健康，2：告警，3：异常</p>
 * @method void setInstanceStatus(integer $InstanceStatus) 设置<p>投递状态，1：健康，2：告警，3：异常</p>
 * @method integer getPasswordType() 获取<p>密码格式类型：0-密文，1-明文</p><p>枚举值：</p><ul><li>0： 密文</li><li>1： 明文</li></ul>
 * @method void setPasswordType(integer $PasswordType) 设置<p>密码格式类型：0-密文，1-明文</p><p>枚举值：</p><ul><li>0： 密文</li><li>1： 明文</li></ul>
 */
class KafkaConfigDetailV2 extends AbstractModel
{
    /**
     * @var string <p>实例名称 如 云镜测试环境</p>
     */
    public $KafkaName;

    /**
     * @var string <p>实例ID 如 ckafka-ce80kte5</p>
     */
    public $KafkaId;

    /**
     * @var integer <p>接入方式，1公网域名接入，2支撑环境接入，3其他接入, 4 vpc接入</p>
     */
    public $AccessMethod;

    /**
     * @var string <p>接入地址</p>
     */
    public $KafkaAddr;

    /**
     * @var string <p>用户名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UserName;

    /**
     * @var integer <p>0不用密码，1有密码</p>
     */
    public $HasPwd;

    /**
     * @var string <p>密码</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Password;

    /**
     * @var integer <p>是否启用SSL</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EnableSSL;

    /**
     * @var string <p>kafka uin</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CkafkaUin;

    /**
     * @var string <p>地域</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Region;

    /**
     * @var integer <p>峰值带宽</p>
     */
    public $BandWidth;

    /**
     * @var integer <p>磁盘容量</p>
     */
    public $DiskSize;

    /**
     * @var string <p>kafka版本</p>
     */
    public $KafkaVersion;

    /**
     * @var string <p>vpcid</p>
     */
    public $VpcId;

    /**
     * @var string <p>子网id</p>
     */
    public $SubnetId;

    /**
     * @var integer <p>投递状态，1：健康，2：告警，3：异常</p>
     */
    public $InstanceStatus;

    /**
     * @var integer <p>密码格式类型：0-密文，1-明文</p><p>枚举值：</p><ul><li>0： 密文</li><li>1： 明文</li></ul>
     */
    public $PasswordType;

    /**
     * @param string $KafkaName <p>实例名称 如 云镜测试环境</p>
     * @param string $KafkaId <p>实例ID 如 ckafka-ce80kte5</p>
     * @param integer $AccessMethod <p>接入方式，1公网域名接入，2支撑环境接入，3其他接入, 4 vpc接入</p>
     * @param string $KafkaAddr <p>接入地址</p>
     * @param string $UserName <p>用户名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $HasPwd <p>0不用密码，1有密码</p>
     * @param string $Password <p>密码</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $EnableSSL <p>是否启用SSL</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CkafkaUin <p>kafka uin</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Region <p>地域</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $BandWidth <p>峰值带宽</p>
     * @param integer $DiskSize <p>磁盘容量</p>
     * @param string $KafkaVersion <p>kafka版本</p>
     * @param string $VpcId <p>vpcid</p>
     * @param string $SubnetId <p>子网id</p>
     * @param integer $InstanceStatus <p>投递状态，1：健康，2：告警，3：异常</p>
     * @param integer $PasswordType <p>密码格式类型：0-密文，1-明文</p><p>枚举值：</p><ul><li>0： 密文</li><li>1： 明文</li></ul>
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
        if (array_key_exists("KafkaName",$param) and $param["KafkaName"] !== null) {
            $this->KafkaName = $param["KafkaName"];
        }

        if (array_key_exists("KafkaId",$param) and $param["KafkaId"] !== null) {
            $this->KafkaId = $param["KafkaId"];
        }

        if (array_key_exists("AccessMethod",$param) and $param["AccessMethod"] !== null) {
            $this->AccessMethod = $param["AccessMethod"];
        }

        if (array_key_exists("KafkaAddr",$param) and $param["KafkaAddr"] !== null) {
            $this->KafkaAddr = $param["KafkaAddr"];
        }

        if (array_key_exists("UserName",$param) and $param["UserName"] !== null) {
            $this->UserName = $param["UserName"];
        }

        if (array_key_exists("HasPwd",$param) and $param["HasPwd"] !== null) {
            $this->HasPwd = $param["HasPwd"];
        }

        if (array_key_exists("Password",$param) and $param["Password"] !== null) {
            $this->Password = $param["Password"];
        }

        if (array_key_exists("EnableSSL",$param) and $param["EnableSSL"] !== null) {
            $this->EnableSSL = $param["EnableSSL"];
        }

        if (array_key_exists("CkafkaUin",$param) and $param["CkafkaUin"] !== null) {
            $this->CkafkaUin = $param["CkafkaUin"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("BandWidth",$param) and $param["BandWidth"] !== null) {
            $this->BandWidth = $param["BandWidth"];
        }

        if (array_key_exists("DiskSize",$param) and $param["DiskSize"] !== null) {
            $this->DiskSize = $param["DiskSize"];
        }

        if (array_key_exists("KafkaVersion",$param) and $param["KafkaVersion"] !== null) {
            $this->KafkaVersion = $param["KafkaVersion"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("InstanceStatus",$param) and $param["InstanceStatus"] !== null) {
            $this->InstanceStatus = $param["InstanceStatus"];
        }

        if (array_key_exists("PasswordType",$param) and $param["PasswordType"] !== null) {
            $this->PasswordType = $param["PasswordType"];
        }
    }
}
