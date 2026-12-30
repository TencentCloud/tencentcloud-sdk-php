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
 * libra分析集群源数据库信息
 *
 * @method string getSrcInstanceType() 获取<p>源端类型</p>
 * @method void setSrcInstanceType(string $SrcInstanceType) 设置<p>源端类型</p>
 * @method string getAccessType() 获取<p>网络类型</p>
 * @method void setAccessType(string $AccessType) 设置<p>网络类型</p>
 * @method string getSrcInstanceId() 获取<p>源端实例ID</p>
 * @method void setSrcInstanceId(string $SrcInstanceId) 设置<p>源端实例ID</p>
 * @method string getSrcClusterId() 获取<p>源端集群ID</p>
 * @method void setSrcClusterId(string $SrcClusterId) 设置<p>源端集群ID</p>
 * @method string getIP() 获取<p>地址</p>
 * @method void setIP(string $IP) 设置<p>地址</p>
 * @method string getPort() 获取<p>端口</p>
 * @method void setPort(string $Port) 设置<p>端口</p>
 * @method string getUser() 获取<p>用户名</p>
 * @method void setUser(string $User) 设置<p>用户名</p>
 * @method string getPassword() 获取<p>密码</p>
 * @method void setPassword(string $Password) 设置<p>密码</p>
 * @method string getSqlMode() 获取<p>源端sql_mode</p>
 * @method void setSqlMode(string $SqlMode) 设置<p>源端sql_mode</p>
 * @method integer getSrcAppId() 获取<p>源端应用id</p>
 * @method void setSrcAppId(integer $SrcAppId) 设置<p>源端应用id</p>
 * @method string getSrcUin() 获取<p>源端账号</p>
 * @method void setSrcUin(string $SrcUin) 设置<p>源端账号</p>
 * @method string getSrcSubAccountUin() 获取<p>源端子账号</p>
 * @method void setSrcSubAccountUin(string $SrcSubAccountUin) 设置<p>源端子账号</p>
 * @method string getAccountMode() 获取<p>账号</p>
 * @method void setAccountMode(string $AccountMode) 设置<p>账号</p>
 * @method string getRegion() 获取<p>源端实例地域</p>
 * @method void setRegion(string $Region) 设置<p>源端实例地域</p>
 * @method string getOperation() 获取<p>对源端实例的操作</p>
 * @method void setOperation(string $Operation) 设置<p>对源端实例的操作</p>
 */
class LibraDBClusterSrcInfo extends AbstractModel
{
    /**
     * @var string <p>源端类型</p>
     */
    public $SrcInstanceType;

    /**
     * @var string <p>网络类型</p>
     */
    public $AccessType;

    /**
     * @var string <p>源端实例ID</p>
     */
    public $SrcInstanceId;

    /**
     * @var string <p>源端集群ID</p>
     */
    public $SrcClusterId;

    /**
     * @var string <p>地址</p>
     */
    public $IP;

    /**
     * @var string <p>端口</p>
     */
    public $Port;

    /**
     * @var string <p>用户名</p>
     */
    public $User;

    /**
     * @var string <p>密码</p>
     */
    public $Password;

    /**
     * @var string <p>源端sql_mode</p>
     */
    public $SqlMode;

    /**
     * @var integer <p>源端应用id</p>
     */
    public $SrcAppId;

    /**
     * @var string <p>源端账号</p>
     */
    public $SrcUin;

    /**
     * @var string <p>源端子账号</p>
     */
    public $SrcSubAccountUin;

    /**
     * @var string <p>账号</p>
     */
    public $AccountMode;

    /**
     * @var string <p>源端实例地域</p>
     */
    public $Region;

    /**
     * @var string <p>对源端实例的操作</p>
     */
    public $Operation;

    /**
     * @param string $SrcInstanceType <p>源端类型</p>
     * @param string $AccessType <p>网络类型</p>
     * @param string $SrcInstanceId <p>源端实例ID</p>
     * @param string $SrcClusterId <p>源端集群ID</p>
     * @param string $IP <p>地址</p>
     * @param string $Port <p>端口</p>
     * @param string $User <p>用户名</p>
     * @param string $Password <p>密码</p>
     * @param string $SqlMode <p>源端sql_mode</p>
     * @param integer $SrcAppId <p>源端应用id</p>
     * @param string $SrcUin <p>源端账号</p>
     * @param string $SrcSubAccountUin <p>源端子账号</p>
     * @param string $AccountMode <p>账号</p>
     * @param string $Region <p>源端实例地域</p>
     * @param string $Operation <p>对源端实例的操作</p>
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
        if (array_key_exists("SrcInstanceType",$param) and $param["SrcInstanceType"] !== null) {
            $this->SrcInstanceType = $param["SrcInstanceType"];
        }

        if (array_key_exists("AccessType",$param) and $param["AccessType"] !== null) {
            $this->AccessType = $param["AccessType"];
        }

        if (array_key_exists("SrcInstanceId",$param) and $param["SrcInstanceId"] !== null) {
            $this->SrcInstanceId = $param["SrcInstanceId"];
        }

        if (array_key_exists("SrcClusterId",$param) and $param["SrcClusterId"] !== null) {
            $this->SrcClusterId = $param["SrcClusterId"];
        }

        if (array_key_exists("IP",$param) and $param["IP"] !== null) {
            $this->IP = $param["IP"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }

        if (array_key_exists("User",$param) and $param["User"] !== null) {
            $this->User = $param["User"];
        }

        if (array_key_exists("Password",$param) and $param["Password"] !== null) {
            $this->Password = $param["Password"];
        }

        if (array_key_exists("SqlMode",$param) and $param["SqlMode"] !== null) {
            $this->SqlMode = $param["SqlMode"];
        }

        if (array_key_exists("SrcAppId",$param) and $param["SrcAppId"] !== null) {
            $this->SrcAppId = $param["SrcAppId"];
        }

        if (array_key_exists("SrcUin",$param) and $param["SrcUin"] !== null) {
            $this->SrcUin = $param["SrcUin"];
        }

        if (array_key_exists("SrcSubAccountUin",$param) and $param["SrcSubAccountUin"] !== null) {
            $this->SrcSubAccountUin = $param["SrcSubAccountUin"];
        }

        if (array_key_exists("AccountMode",$param) and $param["AccountMode"] !== null) {
            $this->AccountMode = $param["AccountMode"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("Operation",$param) and $param["Operation"] !== null) {
            $this->Operation = $param["Operation"];
        }
    }
}
