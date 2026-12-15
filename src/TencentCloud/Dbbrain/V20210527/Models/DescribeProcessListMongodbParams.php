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
 * MongoDB 产品会话查询特有参数。
 *
 * @method integer getId() 获取<p>线程的ID，用于筛选线程列表。</p>
 * @method void setId(integer $Id) 设置<p>线程的ID，用于筛选线程列表。</p>
 * @method string getHost() 获取<p>线程的操作主机地址，用于筛选线程列表。</p>
 * @method void setHost(string $Host) 设置<p>线程的操作主机地址，用于筛选线程列表。</p>
 * @method string getDb() 获取<p>线程的操作数据库，用于筛选线程列表，如果是多个使用 &#39;,&#39; 分割。</p>
 * @method void setDb(string $Db) 设置<p>线程的操作数据库，用于筛选线程列表，如果是多个使用 &#39;,&#39; 分割。</p>
 * @method string getCommand() 获取<p>命令过滤条件（本地扩展参数，非 v1 官方入参）。</p>
 * @method void setCommand(string $Command) 设置<p>命令过滤条件（本地扩展参数，非 v1 官方入参）。</p>
 * @method integer getTime() 获取<p>线程的操作时长最小值，单位秒，用于筛选操作时长大于该值的线程列表。</p>
 * @method void setTime(integer $Time) 设置<p>线程的操作时长最小值，单位秒，用于筛选操作时长大于该值的线程列表。</p>
 * @method string getType() 获取<p>命令类型，如果是多个使用 &#39;,&#39; 分割。</p>
 * @method void setType(string $Type) 设置<p>命令类型，如果是多个使用 &#39;,&#39; 分割。</p>
 */
class DescribeProcessListMongodbParams extends AbstractModel
{
    /**
     * @var integer <p>线程的ID，用于筛选线程列表。</p>
     */
    public $Id;

    /**
     * @var string <p>线程的操作主机地址，用于筛选线程列表。</p>
     */
    public $Host;

    /**
     * @var string <p>线程的操作数据库，用于筛选线程列表，如果是多个使用 &#39;,&#39; 分割。</p>
     */
    public $Db;

    /**
     * @var string <p>命令过滤条件（本地扩展参数，非 v1 官方入参）。</p>
     */
    public $Command;

    /**
     * @var integer <p>线程的操作时长最小值，单位秒，用于筛选操作时长大于该值的线程列表。</p>
     */
    public $Time;

    /**
     * @var string <p>命令类型，如果是多个使用 &#39;,&#39; 分割。</p>
     */
    public $Type;

    /**
     * @param integer $Id <p>线程的ID，用于筛选线程列表。</p>
     * @param string $Host <p>线程的操作主机地址，用于筛选线程列表。</p>
     * @param string $Db <p>线程的操作数据库，用于筛选线程列表，如果是多个使用 &#39;,&#39; 分割。</p>
     * @param string $Command <p>命令过滤条件（本地扩展参数，非 v1 官方入参）。</p>
     * @param integer $Time <p>线程的操作时长最小值，单位秒，用于筛选操作时长大于该值的线程列表。</p>
     * @param string $Type <p>命令类型，如果是多个使用 &#39;,&#39; 分割。</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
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

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }
    }
}
