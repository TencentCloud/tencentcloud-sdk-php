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
namespace TencentCloud\Es\V20180416\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 灰度升级流程详情
 *
 * @method string getStatus() 获取<p>灰度升级流程状态</p><p>枚举值：</p><ul><li>rolling： 滚动中</li><li>waiting_decision： 待决策</li><li>rolling_back： 回滚中</li><li>succeeded： 已成功</li><li>rolled_back： 已回滚</li><li>failed： 失败</li></ul>
 * @method void setStatus(string $Status) 设置<p>灰度升级流程状态</p><p>枚举值：</p><ul><li>rolling： 滚动中</li><li>waiting_decision： 待决策</li><li>rolling_back： 回滚中</li><li>succeeded： 已成功</li><li>rolled_back： 已回滚</li><li>failed： 失败</li></ul>
 * @method array getAvailableActions() 获取<p>灰度流程当前节点可执行动作</p><p>枚举值：</p><ul><li>continue： 继续</li><li>replace： 下线并补扩恢复</li><li>pause： 暂停</li></ul>
 * @method void setAvailableActions(array $AvailableActions) 设置<p>灰度流程当前节点可执行动作</p><p>枚举值：</p><ul><li>continue： 继续</li><li>replace： 下线并补扩恢复</li><li>pause： 暂停</li></ul>
 * @method array getBatches() 获取<p>灰度批次详情</p>
 * @method void setBatches(array $Batches) 设置<p>灰度批次详情</p>
 */
class GrayUpgradeOperation extends AbstractModel
{
    /**
     * @var string <p>灰度升级流程状态</p><p>枚举值：</p><ul><li>rolling： 滚动中</li><li>waiting_decision： 待决策</li><li>rolling_back： 回滚中</li><li>succeeded： 已成功</li><li>rolled_back： 已回滚</li><li>failed： 失败</li></ul>
     */
    public $Status;

    /**
     * @var array <p>灰度流程当前节点可执行动作</p><p>枚举值：</p><ul><li>continue： 继续</li><li>replace： 下线并补扩恢复</li><li>pause： 暂停</li></ul>
     */
    public $AvailableActions;

    /**
     * @var array <p>灰度批次详情</p>
     */
    public $Batches;

    /**
     * @param string $Status <p>灰度升级流程状态</p><p>枚举值：</p><ul><li>rolling： 滚动中</li><li>waiting_decision： 待决策</li><li>rolling_back： 回滚中</li><li>succeeded： 已成功</li><li>rolled_back： 已回滚</li><li>failed： 失败</li></ul>
     * @param array $AvailableActions <p>灰度流程当前节点可执行动作</p><p>枚举值：</p><ul><li>continue： 继续</li><li>replace： 下线并补扩恢复</li><li>pause： 暂停</li></ul>
     * @param array $Batches <p>灰度批次详情</p>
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
        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("AvailableActions",$param) and $param["AvailableActions"] !== null) {
            $this->AvailableActions = $param["AvailableActions"];
        }

        if (array_key_exists("Batches",$param) and $param["Batches"] !== null) {
            $this->Batches = [];
            foreach ($param["Batches"] as $key => $value){
                $obj = new GrayBatch();
                $obj->deserialize($value);
                array_push($this->Batches, $obj);
            }
        }
    }
}
