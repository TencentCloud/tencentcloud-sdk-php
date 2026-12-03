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
 * 镜像 CLS LogInfo（一条原始日志）
 *
 * @method integer getTime() 获取日志时间，单位 ms
 * @method void setTime(integer $Time) 设置日志时间，单位 ms
 * @method string getTopicId() 获取日志主题 ID
 * @method void setTopicId(string $TopicId) 设置日志主题 ID
 * @method string getTopicName() 获取日志主题名称
 * @method void setTopicName(string $TopicName) 设置日志主题名称
 * @method string getSource() 获取日志来源 IP
 * @method void setSource(string $Source) 设置日志来源 IP
 * @method string getFileName() 获取日志文件名称
 * @method void setFileName(string $FileName) 设置日志文件名称
 * @method string getPkgId() 获取日志上报请求包的 ID
 * @method void setPkgId(string $PkgId) 设置日志上报请求包的 ID
 * @method string getPkgLogId() 获取请求包内日志的 ID
 * @method void setPkgLogId(string $PkgLogId) 设置请求包内日志的 ID
 * @method array getHighLights() 获取符合检索条件的关键词，用于高亮
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setHighLights(array $HighLights) 设置符合检索条件的关键词，用于高亮
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLogJson() 获取日志内容的 Json 序列化字符串
 * @method void setLogJson(string $LogJson) 设置日志内容的 Json 序列化字符串
 * @method string getHostName() 获取日志来源主机名称
 * @method void setHostName(string $HostName) 设置日志来源主机名称
 * @method string getRawLog() 获取原始日志（仅在日志创建索引异常时有值）
 * @method void setRawLog(string $RawLog) 设置原始日志（仅在日志创建索引异常时有值）
 * @method string getIndexStatus() 获取日志创建索引异常原因（仅在日志创建索引异常时有值）
 * @method void setIndexStatus(string $IndexStatus) 设置日志创建索引异常原因（仅在日志创建索引异常时有值）
 */
class ClsLogInfo extends AbstractModel
{
    /**
     * @var integer 日志时间，单位 ms
     */
    public $Time;

    /**
     * @var string 日志主题 ID
     */
    public $TopicId;

    /**
     * @var string 日志主题名称
     */
    public $TopicName;

    /**
     * @var string 日志来源 IP
     */
    public $Source;

    /**
     * @var string 日志文件名称
     */
    public $FileName;

    /**
     * @var string 日志上报请求包的 ID
     */
    public $PkgId;

    /**
     * @var string 请求包内日志的 ID
     */
    public $PkgLogId;

    /**
     * @var array 符合检索条件的关键词，用于高亮
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $HighLights;

    /**
     * @var string 日志内容的 Json 序列化字符串
     */
    public $LogJson;

    /**
     * @var string 日志来源主机名称
     */
    public $HostName;

    /**
     * @var string 原始日志（仅在日志创建索引异常时有值）
     */
    public $RawLog;

    /**
     * @var string 日志创建索引异常原因（仅在日志创建索引异常时有值）
     */
    public $IndexStatus;

    /**
     * @param integer $Time 日志时间，单位 ms
     * @param string $TopicId 日志主题 ID
     * @param string $TopicName 日志主题名称
     * @param string $Source 日志来源 IP
     * @param string $FileName 日志文件名称
     * @param string $PkgId 日志上报请求包的 ID
     * @param string $PkgLogId 请求包内日志的 ID
     * @param array $HighLights 符合检索条件的关键词，用于高亮
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $LogJson 日志内容的 Json 序列化字符串
     * @param string $HostName 日志来源主机名称
     * @param string $RawLog 原始日志（仅在日志创建索引异常时有值）
     * @param string $IndexStatus 日志创建索引异常原因（仅在日志创建索引异常时有值）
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
        if (array_key_exists("Time",$param) and $param["Time"] !== null) {
            $this->Time = $param["Time"];
        }

        if (array_key_exists("TopicId",$param) and $param["TopicId"] !== null) {
            $this->TopicId = $param["TopicId"];
        }

        if (array_key_exists("TopicName",$param) and $param["TopicName"] !== null) {
            $this->TopicName = $param["TopicName"];
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = $param["Source"];
        }

        if (array_key_exists("FileName",$param) and $param["FileName"] !== null) {
            $this->FileName = $param["FileName"];
        }

        if (array_key_exists("PkgId",$param) and $param["PkgId"] !== null) {
            $this->PkgId = $param["PkgId"];
        }

        if (array_key_exists("PkgLogId",$param) and $param["PkgLogId"] !== null) {
            $this->PkgLogId = $param["PkgLogId"];
        }

        if (array_key_exists("HighLights",$param) and $param["HighLights"] !== null) {
            $this->HighLights = [];
            foreach ($param["HighLights"] as $key => $value){
                $obj = new ClsHighLightItem();
                $obj->deserialize($value);
                array_push($this->HighLights, $obj);
            }
        }

        if (array_key_exists("LogJson",$param) and $param["LogJson"] !== null) {
            $this->LogJson = $param["LogJson"];
        }

        if (array_key_exists("HostName",$param) and $param["HostName"] !== null) {
            $this->HostName = $param["HostName"];
        }

        if (array_key_exists("RawLog",$param) and $param["RawLog"] !== null) {
            $this->RawLog = $param["RawLog"];
        }

        if (array_key_exists("IndexStatus",$param) and $param["IndexStatus"] !== null) {
            $this->IndexStatus = $param["IndexStatus"];
        }
    }
}
