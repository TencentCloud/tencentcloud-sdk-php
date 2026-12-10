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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 获取SQL脚本运行记录结果返回
 *
 * @method string getContent() 获取<p>执行内容</p>
 * @method void setContent(string $Content) 设置<p>执行内容</p>
 * @method string getCostTime() 获取<p>执行耗时(毫秒)</p>
 * @method void setCostTime(string $CostTime) 设置<p>执行耗时(毫秒)</p>
 * @method string getCreateTime() 获取<p>执行开始时间</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>执行开始时间</p>
 * @method string getDashBoardConf() 获取<p>Dashboard 配置</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDashBoardConf(string $DashBoardConf) 设置<p>Dashboard 配置</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getData() 获取<p>结果数据</p>
 * @method void setData(string $Data) 设置<p>结果数据</p>
 * @method string getResultFilePath() 获取<p>结果文件路径</p>
 * @method void setResultFilePath(string $ResultFilePath) 设置<p>结果文件路径</p>
 * @method array getResultSchema() 获取<p>结果字段列表</p>
 * @method void setResultSchema(array $ResultSchema) 设置<p>结果字段列表</p>
 * @method string getTotalCount() 获取<p>结果总行数</p>
 * @method void setTotalCount(string $TotalCount) 设置<p>结果总行数</p>
 * @method string getDashboardConf() 获取<p>Dashboard 配置</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDashboardConf(string $DashboardConf) 设置<p>Dashboard 配置</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class GetQueryRunRsp extends AbstractModel
{
    /**
     * @var string <p>执行内容</p>
     */
    public $Content;

    /**
     * @var string <p>执行耗时(毫秒)</p>
     */
    public $CostTime;

    /**
     * @var string <p>执行开始时间</p>
     */
    public $CreateTime;

    /**
     * @var string <p>Dashboard 配置</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DashBoardConf;

    /**
     * @var string <p>结果数据</p>
     */
    public $Data;

    /**
     * @var string <p>结果文件路径</p>
     */
    public $ResultFilePath;

    /**
     * @var array <p>结果字段列表</p>
     */
    public $ResultSchema;

    /**
     * @var string <p>结果总行数</p>
     */
    public $TotalCount;

    /**
     * @var string <p>Dashboard 配置</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DashboardConf;

    /**
     * @param string $Content <p>执行内容</p>
     * @param string $CostTime <p>执行耗时(毫秒)</p>
     * @param string $CreateTime <p>执行开始时间</p>
     * @param string $DashBoardConf <p>Dashboard 配置</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Data <p>结果数据</p>
     * @param string $ResultFilePath <p>结果文件路径</p>
     * @param array $ResultSchema <p>结果字段列表</p>
     * @param string $TotalCount <p>结果总行数</p>
     * @param string $DashboardConf <p>Dashboard 配置</p>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = $param["Content"];
        }

        if (array_key_exists("CostTime",$param) and $param["CostTime"] !== null) {
            $this->CostTime = $param["CostTime"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("DashBoardConf",$param) and $param["DashBoardConf"] !== null) {
            $this->DashBoardConf = $param["DashBoardConf"];
        }

        if (array_key_exists("Data",$param) and $param["Data"] !== null) {
            $this->Data = $param["Data"];
        }

        if (array_key_exists("ResultFilePath",$param) and $param["ResultFilePath"] !== null) {
            $this->ResultFilePath = $param["ResultFilePath"];
        }

        if (array_key_exists("ResultSchema",$param) and $param["ResultSchema"] !== null) {
            $this->ResultSchema = [];
            foreach ($param["ResultSchema"] as $key => $value){
                $obj = new QueryResultColumn();
                $obj->deserialize($value);
                array_push($this->ResultSchema, $obj);
            }
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("DashboardConf",$param) and $param["DashboardConf"] !== null) {
            $this->DashboardConf = $param["DashboardConf"];
        }
    }
}
