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
 * CLB 暴露端口信息，单个条目
 *
 * @method string getName() 获取任意符合条件字符串
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setName(string $Name) 设置任意符合条件字符串
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getServiceListenPort() 获取容器服务监听端口号
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setServiceListenPort(integer $ServiceListenPort) 设置容器服务监听端口号
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getPublicVisitPort() 获取CLB监听暴露端口号
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPublicVisitPort(integer $PublicVisitPort) 设置CLB监听暴露端口号
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getBindStatus() 获取端口绑定状态
 * @method void setBindStatus(string $BindStatus) 设置端口绑定状态
 * @method string getProtocol() 获取协议
 * @method void setProtocol(string $Protocol) 设置协议
 * @method boolean getUnbindClb() 获取是否取消绑定 Clb
 * @method void setUnbindClb(boolean $UnbindClb) 设置是否取消绑定 Clb
 */
class PortElement extends AbstractModel
{
    /**
     * @var string 任意符合条件字符串
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Name;

    /**
     * @var integer 容器服务监听端口号
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ServiceListenPort;

    /**
     * @var integer CLB监听暴露端口号
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PublicVisitPort;

    /**
     * @var string 端口绑定状态
     */
    public $BindStatus;

    /**
     * @var string 协议
     */
    public $Protocol;

    /**
     * @var boolean 是否取消绑定 Clb
     */
    public $UnbindClb;

    /**
     * @param string $Name 任意符合条件字符串
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $ServiceListenPort 容器服务监听端口号
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $PublicVisitPort CLB监听暴露端口号
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $BindStatus 端口绑定状态
     * @param string $Protocol 协议
     * @param boolean $UnbindClb 是否取消绑定 Clb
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("ServiceListenPort",$param) and $param["ServiceListenPort"] !== null) {
            $this->ServiceListenPort = $param["ServiceListenPort"];
        }

        if (array_key_exists("PublicVisitPort",$param) and $param["PublicVisitPort"] !== null) {
            $this->PublicVisitPort = $param["PublicVisitPort"];
        }

        if (array_key_exists("BindStatus",$param) and $param["BindStatus"] !== null) {
            $this->BindStatus = $param["BindStatus"];
        }

        if (array_key_exists("Protocol",$param) and $param["Protocol"] !== null) {
            $this->Protocol = $param["Protocol"];
        }

        if (array_key_exists("UnbindClb",$param) and $param["UnbindClb"] !== null) {
            $this->UnbindClb = $param["UnbindClb"];
        }
    }
}
