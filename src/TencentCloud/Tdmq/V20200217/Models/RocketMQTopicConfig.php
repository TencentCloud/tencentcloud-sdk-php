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
namespace TencentCloud\Tdmq\V20200217\Models;
use TencentCloud\Common\AbstractModel;

/**
 * RocketMQ主题配置信息
 *
 * @method string getNamespace() 获取<p>命名空间</p>
 * @method void setNamespace(string $Namespace) 设置<p>命名空间</p>
 * @method string getTopicName() 获取<p>主题名称</p>
 * @method void setTopicName(string $TopicName) 设置<p>主题名称</p>
 * @method string getType() 获取<p>主题类型：<br>Normal，普通<br>PartitionedOrder, 分区顺序<br>Transaction，事务消息<br>DelayScheduled，延迟/定时消息</p>
 * @method void setType(string $Type) 设置<p>主题类型：<br>Normal，普通<br>PartitionedOrder, 分区顺序<br>Transaction，事务消息<br>DelayScheduled，延迟/定时消息</p>
 * @method integer getPartitions() 获取<p>分区个数</p>
 * @method void setPartitions(integer $Partitions) 设置<p>分区个数</p>
 * @method string getRemark() 获取<p>备注信息</p>
 * @method void setRemark(string $Remark) 设置<p>备注信息</p>
 * @method array getTagList() 获取<p>绑定的标签列表</p>
 * @method void setTagList(array $TagList) 设置<p>绑定的标签列表</p>
 */
class RocketMQTopicConfig extends AbstractModel
{
    /**
     * @var string <p>命名空间</p>
     */
    public $Namespace;

    /**
     * @var string <p>主题名称</p>
     */
    public $TopicName;

    /**
     * @var string <p>主题类型：<br>Normal，普通<br>PartitionedOrder, 分区顺序<br>Transaction，事务消息<br>DelayScheduled，延迟/定时消息</p>
     */
    public $Type;

    /**
     * @var integer <p>分区个数</p>
     */
    public $Partitions;

    /**
     * @var string <p>备注信息</p>
     */
    public $Remark;

    /**
     * @var array <p>绑定的标签列表</p>
     */
    public $TagList;

    /**
     * @param string $Namespace <p>命名空间</p>
     * @param string $TopicName <p>主题名称</p>
     * @param string $Type <p>主题类型：<br>Normal，普通<br>PartitionedOrder, 分区顺序<br>Transaction，事务消息<br>DelayScheduled，延迟/定时消息</p>
     * @param integer $Partitions <p>分区个数</p>
     * @param string $Remark <p>备注信息</p>
     * @param array $TagList <p>绑定的标签列表</p>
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
        if (array_key_exists("Namespace",$param) and $param["Namespace"] !== null) {
            $this->Namespace = $param["Namespace"];
        }

        if (array_key_exists("TopicName",$param) and $param["TopicName"] !== null) {
            $this->TopicName = $param["TopicName"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Partitions",$param) and $param["Partitions"] !== null) {
            $this->Partitions = $param["Partitions"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("TagList",$param) and $param["TagList"] !== null) {
            $this->TagList = [];
            foreach ($param["TagList"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->TagList, $obj);
            }
        }
    }
}
