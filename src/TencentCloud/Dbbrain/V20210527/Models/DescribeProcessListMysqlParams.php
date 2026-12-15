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
namespace TencentCloud\Dbbrain\V20210527\Models;
use TencentCloud\Common\AbstractModel;

/**
 * MySQL 系列产品（mysql/cynosdb/tdstore/dcdb/mariadb）会话查询特有参数。
 *
 * @method string getUser() 获取<p>用户名过滤条件。</p>
 * @method void setUser(string $User) 设置<p>用户名过滤条件。</p>
 * @method string getHost() 获取<p>主机地址过滤条件。</p>
 * @method void setHost(string $Host) 设置<p>主机地址过滤条件。</p>
 * @method string getDb() 获取<p>数据库名过滤条件。</p>
 * @method void setDb(string $Db) 设置<p>数据库名过滤条件。</p>
 * @method string getCommand() 获取<p>命令过滤条件，支持 &quot;Not Sleep&quot; 表示非睡眠连接。</p>
 * @method void setCommand(string $Command) 设置<p>命令过滤条件，支持 &quot;Not Sleep&quot; 表示非睡眠连接。</p>
 * @method integer getTime() 获取<p>执行时间阈值（秒）过滤条件。</p>
 * @method void setTime(integer $Time) 设置<p>执行时间阈值（秒）过滤条件。</p>
 * @method integer getId() 获取<p>会话ID过滤条件。</p>
 * @method void setId(integer $Id) 设置<p>会话ID过滤条件。</p>
 * @method string getState() 获取<p>会话状态过滤条件。</p>
 * @method void setState(string $State) 设置<p>会话状态过滤条件。</p>
 * @method string getInfo() 获取<p>SQL信息过滤条件。</p>
 * @method void setInfo(string $Info) 设置<p>SQL信息过滤条件。</p>
 * @method array getStatDimensions() 获取<p>会话统计维度，目前仅支持 SqlTag。示例：[{&quot;Dimension&quot;:&quot;SqlTag&quot;,&quot;Data&quot;:[&quot;p=position&quot;,&quot;c=idCard&quot;]}]。</p>
 * @method void setStatDimensions(array $StatDimensions) 设置<p>会话统计维度，目前仅支持 SqlTag。示例：[{&quot;Dimension&quot;:&quot;SqlTag&quot;,&quot;Data&quot;:[&quot;p=position&quot;,&quot;c=idCard&quot;]}]。</p>
 */
class DescribeProcessListMysqlParams extends AbstractModel
{
    /**
     * @var string <p>用户名过滤条件。</p>
     */
    public $User;

    /**
     * @var string <p>主机地址过滤条件。</p>
     */
    public $Host;

    /**
     * @var string <p>数据库名过滤条件。</p>
     */
    public $Db;

    /**
     * @var string <p>命令过滤条件，支持 &quot;Not Sleep&quot; 表示非睡眠连接。</p>
     */
    public $Command;

    /**
     * @var integer <p>执行时间阈值（秒）过滤条件。</p>
     */
    public $Time;

    /**
     * @var integer <p>会话ID过滤条件。</p>
     */
    public $Id;

    /**
     * @var string <p>会话状态过滤条件。</p>
     */
    public $State;

    /**
     * @var string <p>SQL信息过滤条件。</p>
     */
    public $Info;

    /**
     * @var array <p>会话统计维度，目前仅支持 SqlTag。示例：[{&quot;Dimension&quot;:&quot;SqlTag&quot;,&quot;Data&quot;:[&quot;p=position&quot;,&quot;c=idCard&quot;]}]。</p>
     */
    public $StatDimensions;

    /**
     * @param string $User <p>用户名过滤条件。</p>
     * @param string $Host <p>主机地址过滤条件。</p>
     * @param string $Db <p>数据库名过滤条件。</p>
     * @param string $Command <p>命令过滤条件，支持 &quot;Not Sleep&quot; 表示非睡眠连接。</p>
     * @param integer $Time <p>执行时间阈值（秒）过滤条件。</p>
     * @param integer $Id <p>会话ID过滤条件。</p>
     * @param string $State <p>会话状态过滤条件。</p>
     * @param string $Info <p>SQL信息过滤条件。</p>
     * @param array $StatDimensions <p>会话统计维度，目前仅支持 SqlTag。示例：[{&quot;Dimension&quot;:&quot;SqlTag&quot;,&quot;Data&quot;:[&quot;p=position&quot;,&quot;c=idCard&quot;]}]。</p>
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
        if (array_key_exists("User",$param) and $param["User"] !== null) {
            $this->User = $param["User"];
        }

        if (array_key_exists("Host",$param) and $param["Host"] !== null) {
            $this->Host = $param["Host"];
        }

        if (array_key_exists("Db",$param) and $param["Db"] !== null) {
            $this->Db = $param["Db"];
        }

        if (array_key_exists("Command",$param) and $param["Command"] !== null) {
            $this->Command = $param["Command"];
        }

        if (array_key_exists("Time",$param) and $param["Time"] !== null) {
            $this->Time = $param["Time"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("State",$param) and $param["State"] !== null) {
            $this->State = $param["State"];
        }

        if (array_key_exists("Info",$param) and $param["Info"] !== null) {
            $this->Info = $param["Info"];
        }

        if (array_key_exists("StatDimensions",$param) and $param["StatDimensions"] !== null) {
            $this->StatDimensions = [];
            foreach ($param["StatDimensions"] as $key => $value){
                $obj = new StatDimension();
                $obj->deserialize($value);
                array_push($this->StatDimensions, $obj);
            }
        }
    }
}
