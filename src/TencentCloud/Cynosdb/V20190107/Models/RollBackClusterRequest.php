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
 * RollBackCluster请求参数结构体
 *
 * @method string getClusterId() 获取<p>集群ID</p>
 * @method void setClusterId(string $ClusterId) 设置<p>集群ID</p>
 * @method string getRollbackStrategy() 获取<p>回档策略 timeRollback-按时间点回档 snapRollback-按备份文件回档</p>
 * @method void setRollbackStrategy(string $RollbackStrategy) 设置<p>回档策略 timeRollback-按时间点回档 snapRollback-按备份文件回档</p>
 * @method integer getRollbackId() 获取<p>备份文件ID。<br>回档策略为按备份文件回档时必填。</p>
 * @method void setRollbackId(integer $RollbackId) 设置<p>备份文件ID。<br>回档策略为按备份文件回档时必填。</p>
 * @method string getExpectTime() 获取<p>期望回档时间。<br>回档策略为timeRollback按时间点回档时必填。</p>
 * @method void setExpectTime(string $ExpectTime) 设置<p>期望回档时间。<br>回档策略为timeRollback按时间点回档时必填。</p>
 * @method integer getExpectTimeThresh() 获取<p>期望阈值（已废弃）</p>
 * @method void setExpectTimeThresh(integer $ExpectTimeThresh) 设置<p>期望阈值（已废弃）</p>
 * @method array getRollbackDatabases() 获取<p>回档数据库列表</p>
 * @method void setRollbackDatabases(array $RollbackDatabases) 设置<p>回档数据库列表</p>
 * @method array getRollbackTables() 获取<p>回档数据库表列表</p>
 * @method void setRollbackTables(array $RollbackTables) 设置<p>回档数据库表列表</p>
 * @method string getRollbackMode() 获取<p>按时间点回档模式，full: 普通; db: 快速; table: 极速  （默认是普通）</p>
 * @method void setRollbackMode(string $RollbackMode) 设置<p>按时间点回档模式，full: 普通; db: 快速; table: 极速  （默认是普通）</p>
 * @method string getVaultId() 获取<p>保险箱id</p>
 * @method void setVaultId(string $VaultId) 设置<p>保险箱id</p>
 */
class RollBackClusterRequest extends AbstractModel
{
    /**
     * @var string <p>集群ID</p>
     */
    public $ClusterId;

    /**
     * @var string <p>回档策略 timeRollback-按时间点回档 snapRollback-按备份文件回档</p>
     */
    public $RollbackStrategy;

    /**
     * @var integer <p>备份文件ID。<br>回档策略为按备份文件回档时必填。</p>
     */
    public $RollbackId;

    /**
     * @var string <p>期望回档时间。<br>回档策略为timeRollback按时间点回档时必填。</p>
     */
    public $ExpectTime;

    /**
     * @var integer <p>期望阈值（已废弃）</p>
     */
    public $ExpectTimeThresh;

    /**
     * @var array <p>回档数据库列表</p>
     */
    public $RollbackDatabases;

    /**
     * @var array <p>回档数据库表列表</p>
     */
    public $RollbackTables;

    /**
     * @var string <p>按时间点回档模式，full: 普通; db: 快速; table: 极速  （默认是普通）</p>
     */
    public $RollbackMode;

    /**
     * @var string <p>保险箱id</p>
     */
    public $VaultId;

    /**
     * @param string $ClusterId <p>集群ID</p>
     * @param string $RollbackStrategy <p>回档策略 timeRollback-按时间点回档 snapRollback-按备份文件回档</p>
     * @param integer $RollbackId <p>备份文件ID。<br>回档策略为按备份文件回档时必填。</p>
     * @param string $ExpectTime <p>期望回档时间。<br>回档策略为timeRollback按时间点回档时必填。</p>
     * @param integer $ExpectTimeThresh <p>期望阈值（已废弃）</p>
     * @param array $RollbackDatabases <p>回档数据库列表</p>
     * @param array $RollbackTables <p>回档数据库表列表</p>
     * @param string $RollbackMode <p>按时间点回档模式，full: 普通; db: 快速; table: 极速  （默认是普通）</p>
     * @param string $VaultId <p>保险箱id</p>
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

        if (array_key_exists("RollbackStrategy",$param) and $param["RollbackStrategy"] !== null) {
            $this->RollbackStrategy = $param["RollbackStrategy"];
        }

        if (array_key_exists("RollbackId",$param) and $param["RollbackId"] !== null) {
            $this->RollbackId = $param["RollbackId"];
        }

        if (array_key_exists("ExpectTime",$param) and $param["ExpectTime"] !== null) {
            $this->ExpectTime = $param["ExpectTime"];
        }

        if (array_key_exists("ExpectTimeThresh",$param) and $param["ExpectTimeThresh"] !== null) {
            $this->ExpectTimeThresh = $param["ExpectTimeThresh"];
        }

        if (array_key_exists("RollbackDatabases",$param) and $param["RollbackDatabases"] !== null) {
            $this->RollbackDatabases = [];
            foreach ($param["RollbackDatabases"] as $key => $value){
                $obj = new RollbackDatabase();
                $obj->deserialize($value);
                array_push($this->RollbackDatabases, $obj);
            }
        }

        if (array_key_exists("RollbackTables",$param) and $param["RollbackTables"] !== null) {
            $this->RollbackTables = [];
            foreach ($param["RollbackTables"] as $key => $value){
                $obj = new RollbackTable();
                $obj->deserialize($value);
                array_push($this->RollbackTables, $obj);
            }
        }

        if (array_key_exists("RollbackMode",$param) and $param["RollbackMode"] !== null) {
            $this->RollbackMode = $param["RollbackMode"];
        }

        if (array_key_exists("VaultId",$param) and $param["VaultId"] !== null) {
            $this->VaultId = $param["VaultId"];
        }
    }
}
