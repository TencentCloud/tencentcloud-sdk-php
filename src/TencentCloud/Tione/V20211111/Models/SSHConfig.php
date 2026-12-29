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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * notebook ssh端口配置
 *
 * @method boolean getEnable() 获取<p>是否开启ssh</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEnable(boolean $Enable) 设置<p>是否开启ssh</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getPublicKey() 获取<p>公钥信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPublicKey(string $PublicKey) 设置<p>公钥信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getPort() 获取<p>端口号</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPort(integer $Port) 设置<p>端口号</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLoginCommand() 获取<p>登录命令</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLoginCommand(string $LoginCommand) 设置<p>登录命令</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getIsAddressChanged() 获取<p>登录地址是否改变</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIsAddressChanged(boolean $IsAddressChanged) 设置<p>登录地址是否改变</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method PodSSHInfo getPodSSHInfo() 获取<p>POD访问信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPodSSHInfo(PodSSHInfo $PodSSHInfo) 设置<p>POD访问信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getVpcSSHInfoList() 获取<p>VPC内访问信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setVpcSSHInfoList(array $VpcSSHInfoList) 设置<p>VPC内访问信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSSHUserName() 获取<p>SSH登陆时系统用户名称</p>
 * @method void setSSHUserName(string $SSHUserName) 设置<p>SSH登陆时系统用户名称</p>
 * @method string getIP() 获取<p>共享网关SSH登陆IP</p>
 * @method void setIP(string $IP) 设置<p>共享网关SSH登陆IP</p>
 * @method array getUserCredentialIdList() 获取<p>SSH凭证列表</p>
 * @method void setUserCredentialIdList(array $UserCredentialIdList) 设置<p>SSH凭证列表</p>
 * @method boolean getDisableSharedPublicAccess() 获取<p>是否关闭 SSH 共享公网访问。仅在 SSHConfig.Enable=true 时生效。false 或未传表示使用共享公网入口；true 表示只开启任务 SSH，不申请共享公网入口。</p><p>默认值：false</p>
 * @method void setDisableSharedPublicAccess(boolean $DisableSharedPublicAccess) 设置<p>是否关闭 SSH 共享公网访问。仅在 SSHConfig.Enable=true 时生效。false 或未传表示使用共享公网入口；true 表示只开启任务 SSH，不申请共享公网入口。</p><p>默认值：false</p>
 */
class SSHConfig extends AbstractModel
{
    /**
     * @var boolean <p>是否开启ssh</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Enable;

    /**
     * @var string <p>公钥信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PublicKey;

    /**
     * @var integer <p>端口号</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Port;

    /**
     * @var string <p>登录命令</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LoginCommand;

    /**
     * @var boolean <p>登录地址是否改变</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IsAddressChanged;

    /**
     * @var PodSSHInfo <p>POD访问信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PodSSHInfo;

    /**
     * @var array <p>VPC内访问信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $VpcSSHInfoList;

    /**
     * @var string <p>SSH登陆时系统用户名称</p>
     */
    public $SSHUserName;

    /**
     * @var string <p>共享网关SSH登陆IP</p>
     */
    public $IP;

    /**
     * @var array <p>SSH凭证列表</p>
     */
    public $UserCredentialIdList;

    /**
     * @var boolean <p>是否关闭 SSH 共享公网访问。仅在 SSHConfig.Enable=true 时生效。false 或未传表示使用共享公网入口；true 表示只开启任务 SSH，不申请共享公网入口。</p><p>默认值：false</p>
     */
    public $DisableSharedPublicAccess;

    /**
     * @param boolean $Enable <p>是否开启ssh</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $PublicKey <p>公钥信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Port <p>端口号</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $LoginCommand <p>登录命令</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $IsAddressChanged <p>登录地址是否改变</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param PodSSHInfo $PodSSHInfo <p>POD访问信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $VpcSSHInfoList <p>VPC内访问信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SSHUserName <p>SSH登陆时系统用户名称</p>
     * @param string $IP <p>共享网关SSH登陆IP</p>
     * @param array $UserCredentialIdList <p>SSH凭证列表</p>
     * @param boolean $DisableSharedPublicAccess <p>是否关闭 SSH 共享公网访问。仅在 SSHConfig.Enable=true 时生效。false 或未传表示使用共享公网入口；true 表示只开启任务 SSH，不申请共享公网入口。</p><p>默认值：false</p>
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
        if (array_key_exists("Enable",$param) and $param["Enable"] !== null) {
            $this->Enable = $param["Enable"];
        }

        if (array_key_exists("PublicKey",$param) and $param["PublicKey"] !== null) {
            $this->PublicKey = $param["PublicKey"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }

        if (array_key_exists("LoginCommand",$param) and $param["LoginCommand"] !== null) {
            $this->LoginCommand = $param["LoginCommand"];
        }

        if (array_key_exists("IsAddressChanged",$param) and $param["IsAddressChanged"] !== null) {
            $this->IsAddressChanged = $param["IsAddressChanged"];
        }

        if (array_key_exists("PodSSHInfo",$param) and $param["PodSSHInfo"] !== null) {
            $this->PodSSHInfo = new PodSSHInfo();
            $this->PodSSHInfo->deserialize($param["PodSSHInfo"]);
        }

        if (array_key_exists("VpcSSHInfoList",$param) and $param["VpcSSHInfoList"] !== null) {
            $this->VpcSSHInfoList = [];
            foreach ($param["VpcSSHInfoList"] as $key => $value){
                $obj = new VpcSSHInfo();
                $obj->deserialize($value);
                array_push($this->VpcSSHInfoList, $obj);
            }
        }

        if (array_key_exists("SSHUserName",$param) and $param["SSHUserName"] !== null) {
            $this->SSHUserName = $param["SSHUserName"];
        }

        if (array_key_exists("IP",$param) and $param["IP"] !== null) {
            $this->IP = $param["IP"];
        }

        if (array_key_exists("UserCredentialIdList",$param) and $param["UserCredentialIdList"] !== null) {
            $this->UserCredentialIdList = $param["UserCredentialIdList"];
        }

        if (array_key_exists("DisableSharedPublicAccess",$param) and $param["DisableSharedPublicAccess"] !== null) {
            $this->DisableSharedPublicAccess = $param["DisableSharedPublicAccess"];
        }
    }
}
